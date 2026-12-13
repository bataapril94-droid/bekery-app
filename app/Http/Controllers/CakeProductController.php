<?php

namespace App\Http\Controllers;

use App\Http\Resources\CakeProductResource;
use App\Http\Requests\SaveCakeProductRequest;
use App\Models\CakeProduct;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

class CakeProductController extends Controller
{
    public function show(CakeProduct $cakeProduct): View
    {
        return view('react.page', [
            'page' => 'cake',
            'title' => $cakeProduct->cake_flavor.' | Artisan Bakery',
            'description' => $cakeProduct->description(),
            'props' => [
                'cake' => CakeProductResource::make($cakeProduct)->resolve(),
            ],
        ]);
    }

    public function index(): View
    {
        return view('admin.cakes.index', [
            'cakes' => CakeProduct::query()
                ->withCount('bakeryOrders')
                ->orderBy('cake_flavor')
                ->orderBy('cake_size')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.cakes.form', [
            'cake' => new CakeProduct(),
            'editing' => false,
        ]);
    }

    public function store(SaveCakeProductRequest $request): RedirectResponse
    {
        CakeProduct::create($request->validated());

        return redirect()
            ->route('admin.cakes.index')
            ->with('success', 'Cake added to the catalog.');
    }

    public function edit(CakeProduct $cakeProduct): View
    {
        return view('admin.cakes.form', [
            'cake' => $cakeProduct,
            'editing' => true,
        ]);
    }

    public function update(SaveCakeProductRequest $request, CakeProduct $cakeProduct): RedirectResponse
    {
        $cakeProduct->update($request->validated());

        return redirect()
            ->route('admin.cakes.index')
            ->with('success', 'Cake details updated.');
    }

    public function destroy(CakeProduct $cakeProduct): RedirectResponse
    {
        if ($cakeProduct->bakeryOrders()->exists()) {
            return redirect()
                ->route('admin.cakes.index')
                ->withErrors(['cake' => 'This cake has bookings and cannot be deleted.']);
        }

        try {
            $cakeProduct->delete();
        } catch (QueryException $exception) {
            if (! in_array($exception->errorInfo[0] ?? null, ['23000', '23503'], true)) {
                throw $exception;
            }

            return redirect()
                ->route('admin.cakes.index')
                ->withErrors(['cake' => 'This cake has bookings and cannot be deleted.']);
        }

        return redirect()
            ->route('admin.cakes.index')
            ->with('success', 'Cake removed from the catalog.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\CakeProductResource;
use App\Http\Requests\SaveCakeProductRequest;
use App\Models\CakeProduct;
use App\Support\SpaPageResponse;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CakeProductController extends Controller
{
    public function show(CakeProduct $cakeProduct, SpaPageResponse $spaPage): Response
    {
        return $spaPage->render(
            'cake',
            [
                'cake' => CakeProductResource::make($cakeProduct)->resolve(),
            ],
            $cakeProduct->cake_flavor.' | Artisan Bakery',
            $cakeProduct->description()
        );
    }

    public function index(Request $request, SpaPageResponse $spaPage): Response
    {
        $cakes = CakeProduct::query()
            ->withCount('bakeryOrders')
            ->orderBy('cake_flavor')
            ->orderBy('cake_size')
            ->paginate(15);
        $props = $spaPage->formProps($request);

        return $spaPage->render(
            'admin-cakes',
            [
                'cakes' => $cakes->getCollection()
                    ->map(fn (CakeProduct $cake) => CakeProductResource::make($cake)->resolve() + [
                        'bookingsCount' => (int) $cake->bakery_orders_count,
                    ])
                    ->all(),
                'pagination' => $spaPage->pagination($cakes),
                'adminName' => (string) $request->user()->name,
                'success' => $request->session()->get('success'),
                'errors' => $props['errors'],
                'csrfToken' => $props['csrfToken'],
            ],
            'Manage cakes | Artisan Bakery'
        );
    }

    public function create(Request $request, SpaPageResponse $spaPage): Response
    {
        return $this->formResponse($request, $spaPage, null, false);
    }

    public function store(SaveCakeProductRequest $request): RedirectResponse
    {
        CakeProduct::create($request->validated());

        return redirect()
            ->route('admin.cakes.index')
            ->with('success', 'Cake added to the catalog.');
    }

    public function edit(Request $request, CakeProduct $cakeProduct, SpaPageResponse $spaPage): Response
    {
        return $this->formResponse($request, $spaPage, $cakeProduct, true);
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

    private function formResponse(
        Request $request,
        SpaPageResponse $spaPage,
        ?CakeProduct $cakeProduct,
        bool $editing
    ): Response {
        $props = $spaPage->formProps($request);

        return $spaPage->render(
            'admin-cake-form',
            [
                'cake' => $cakeProduct
                    ? CakeProductResource::make($cakeProduct)->resolve()
                    : null,
                'editing' => $editing,
                'adminName' => (string) $request->user()->name,
                'csrfToken' => $props['csrfToken'],
                'oldInput' => $props['oldInput'],
                'errors' => $props['errors'],
            ],
            $editing ? 'Edit cake | Artisan Bakery' : 'Add a Cake | Artisan Bakery'
        );
    }
}

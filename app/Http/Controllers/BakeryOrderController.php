<?php

namespace App\Http\Controllers;

use App\Http\Resources\CakeProductResource;
use App\Http\Requests\UpdateBakeryOrderStatusRequest;
use App\Http\Requests\StoreBakeryOrderRequest;
use App\Models\BakeryOrder;
use App\Models\CakeProduct;
use App\Services\BakeryOrderService;
use App\Services\PickupSlotService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\ViewErrorBag;

class BakeryOrderController extends Controller
{
    public function __construct(
        private readonly BakeryOrderService $bakeryOrderService,
        private readonly PickupSlotService $pickupSlotService
    ) {
    }

    public function create(Request $request): View
    {
        $cakes = CakeProduct::query()
            ->orderBy('cake_flavor')
            ->orderBy('cake_size')
            ->get();
        $requestedCakeId = filter_var($request->query('cake_product_id'), FILTER_VALIDATE_INT);
        $errorBag = $request->session()->get('errors');
        $oldInput = $request->session()->get('_old_input', []);
        $oldInput = is_array($oldInput)
            ? array_filter(
                $oldInput,
                static fn (mixed $value): bool => is_string($value)
                    || is_int($value)
                    || is_float($value)
                    || $value === null
            )
            : [];

        return view('react.page', [
            'page' => 'booking',
            'title' => 'Book a Cake | Artisan Bakery',
            'description' => 'Choose a handcrafted cake, personalize your order, and reserve an available pickup time.',
            'props' => [
                'cakes' => CakeProductResource::collection($cakes)->resolve(),
                'pickupSlots' => $this->pickupSlotService->availableSlots(),
                'selectedCakeId' => $requestedCakeId === false ? null : $requestedCakeId,
                'oldInput' => $oldInput,
                'errors' => $errorBag instanceof ViewErrorBag
                    ? $errorBag->getBag('default')->getMessages()
                    : [],
                'success' => $request->session()->get('success'),
                'csrfToken' => csrf_token(),
                'auth' => [
                    'loggedIn' => auth()->check(),
                    'isAdmin' => (bool) auth()->user()?->is_admin,
                ],
            ],
        ]);
    }

    public function store(StoreBakeryOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->bakeryOrderService->createOrder($data);

        return redirect()
            ->route('bakery.order.create')
            ->with('success', 'Your booking request has been received.');
    }

    public function cancel(Request $request, BakeryOrder $bakeryOrder): RedirectResponse
    {
        $this->bakeryOrderService->cancelOrder($bakeryOrder);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Your booking has been cancelled.');
    }

    public function updateStatus(
        UpdateBakeryOrderStatusRequest $request,
        BakeryOrder $bakeryOrder
    ): RedirectResponse {
        $this->bakeryOrderService->updateStatus(
            $bakeryOrder,
            $request->validated('order_status')
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Order status updated.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\CakeProductResource;
use App\Http\Requests\UpdateBakeryOrderStatusRequest;
use App\Http\Requests\StoreBakeryOrderRequest;
use App\Models\BakeryOrder;
use App\Models\CakeProduct;
use App\Services\BakeryOrderService;
use App\Services\PickupSlotService;
use App\Support\SpaPageResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BakeryOrderController extends Controller
{
    public function __construct(
        private readonly BakeryOrderService $bakeryOrderService,
        private readonly PickupSlotService $pickupSlotService
    ) {
    }

    public function create(Request $request, SpaPageResponse $spaPage): Response
    {
        $cakes = CakeProduct::query()
            ->orderBy('cake_flavor')
            ->orderBy('cake_size')
            ->get();
        $requestedCakeId = filter_var($request->query('cake_product_id'), FILTER_VALIDATE_INT);

        return $spaPage->render(
            'booking',
            [
                'cakes' => CakeProductResource::collection($cakes)->resolve(),
                'pickupSlots' => $this->pickupSlotService->availableSlots(),
                'selectedCakeId' => $requestedCakeId === false ? null : $requestedCakeId,
                ...$spaPage->formProps($request),
                'success' => $request->session()->get('success'),
                'auth' => [
                    'loggedIn' => auth()->check(),
                    'isAdmin' => (bool) auth()->user()?->is_admin,
                ],
            ],
            'Book a Cake | Artisan Bakery',
            'Choose a handcrafted cake, personalize your order, and reserve an available pickup time.'
        );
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

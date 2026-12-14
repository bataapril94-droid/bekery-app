<?php

namespace App\Http\Controllers;

use App\Models\BakeryOrder;
use App\Services\DashboardService;
use App\Support\SpaPageResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function index(Request $request, SpaPageResponse $spaPage): Response
    {
        $data = $this->dashboardService->getDashboardData();
        $bookings = $data['bookings'];
        $formProps = $spaPage->formProps($request);

        return $spaPage->render(
            'dashboard',
            [
                'adminName' => (string) $request->user()->name,
                'bookings' => $bookings->getCollection()
                    ->map(fn (BakeryOrder $booking) => [
                        'id' => $booking->order_id,
                        'customerName' => $booking->customer->customer_name,
                        'phone' => $booking->customer->contact_phone,
                        'cake' => $booking->cakeProduct->cake_flavor,
                        'size' => $booking->cakeProduct->cake_size,
                        'quantity' => $booking->quantity,
                        'pickupAt' => $booking->pickup_datetime->format('M j, Y g:i A'),
                        'status' => $booking->order_status,
                        'customization' => [
                            'inscription' => $booking->customization?->custom_inscription,
                            'notes' => $booking->customization?->special_instructions,
                        ],
                        'payment' => $booking->payment ? [
                            'id' => $booking->payment->payment_id,
                            'deposit' => (float) $booking->payment->total_deposit,
                            'balanceDue' => (float) $booking->payment->balance_due,
                            'method' => $booking->payment->payment_method,
                            'status' => $booking->payment->payment_status,
                            'reference' => $booking->payment->payment_reference,
                        ] : null,
                    ])
                    ->all(),
                'pagination' => $spaPage->pagination($bookings),
                'upcomingPickups' => $data['upcomingPickups'],
                'totalOrders' => $data['totalOrders'],
                'pendingOrders' => $data['pendingOrders'],
                'confirmedOrders' => $data['confirmedOrders'],
                'completedOrders' => $data['completedOrders'],
                'success' => $request->session()->get('success'),
                'errors' => $formProps['errors'],
                'csrfToken' => $formProps['csrfToken'],
            ],
            'Admin bookings | Artisan Bakery'
        );
    }
}

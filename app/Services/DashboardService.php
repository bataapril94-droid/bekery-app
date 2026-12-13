<?php

namespace App\Services;

use App\Models\BakeryOrder;

class DashboardService
{
    public function getDashboardData(): array
    {
        $now = now();

        $bookings = BakeryOrder::with(['customer', 'cakeProduct', 'customization', 'payment'])
            ->orderByDesc('pickup_datetime')
            ->paginate(10);

        $upcomingPickups = BakeryOrder::with(['customer', 'cakeProduct'])
            ->where('order_status', '!=', 'cancelled')
            ->where('pickup_datetime', '>=', $now)
            ->oldest('pickup_datetime')
            ->limit(6)
            ->get()
            ->map(fn (BakeryOrder $order) => [
                'date' => $order->pickup_datetime->format('D, M j'),
                'time' => $order->pickup_datetime->format('g:i A'),
                'customer' => $order->customer->customer_name,
                'cake' => $order->cakeProduct->cake_flavor,
                'type' => 'Pickup',
            ])
            ->all();

        return [
            'bookings' => $bookings,
            'upcomingPickups' => $upcomingPickups,
            'totalOrders' => BakeryOrder::query()->count(),
            'pendingOrders' => BakeryOrder::query()->where('order_status', 'pending')->count(),
            'confirmedOrders' => BakeryOrder::query()->where('order_status', 'confirmed')->count(),
            'completedOrders' => BakeryOrder::query()->where('order_status', 'completed')->count(),
        ];
    }
}

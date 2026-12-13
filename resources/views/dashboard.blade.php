<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbf9f5">
    <title>Bookings | The Artisan Oven</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<<<<<<< HEAD

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="min-h-screen md:flex">

        <aside class="border-b border-gray-200 bg-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:border-b-0 md:border-r">
            <div class="px-6 py-5">
                <a href="{{ route('bakery.order.create') }}" class="text-lg font-semibold tracking-tight text-gray-900">
                    Custom Bakery Booking
                </a>
                <p class="mt-1 text-xs font-medium uppercase tracking-widest text-gray-400">Admin panel</p>
            </div>

            <nav aria-label="Main navigation" class="flex gap-2 overflow-x-auto px-4 pb-4 md:flex-col md:px-3 md:py-4">
                <a href="{{ route('dashboard') }}" aria-current="page"
                   class="whitespace-nowrap rounded-lg bg-gray-100 px-3 py-2.5 text-sm font-semibold text-gray-900">
                    Bookings
                </a>
                <a href="{{ route('admin.cakes.index') }}"
                   class="whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                    Manage cakes
                </a>
                <a href="{{ route('bakery.order.create') }}"
                   class="whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                    Public booking page
                </a>
            </nav>

            <div class="hidden border-t border-gray-200 p-4 md:mt-auto md:block">
                <p class="truncate text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                <p class="mt-1 text-xs text-gray-500">Admin</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        Log out
                    </button>
                </form>
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 px-6 py-3 md:hidden">
                <span class="truncate text-sm font-medium text-gray-700">{{ auth()->user()->name }}</span>
=======
<body class="min-h-screen bg-[#fbf9f5] text-[#30271f] antialiased">
    <div class="min-h-screen md:grid md:grid-cols-[240px_minmax(0,1fr)]">
        <aside class="border-b border-[#e8e2da] bg-[#fbfaf7] px-5 py-5 md:sticky md:top-0 md:h-screen md:self-start md:border-b-0 md:border-r md:px-6 md:py-7" aria-label="Admin sidebar">
            <a href="{{ route('dashboard') }}" class="font-serif text-lg font-semibold text-[#30271f]">The Artisan Oven</a>
            <p class="mt-2 text-xs text-[#74695f]">Admin · {{ auth()->user()->name }}</p>
            <nav aria-label="Admin navigation" class="mt-8 flex flex-wrap gap-x-5 gap-y-3 text-sm md:flex-col md:gap-2">
                <a href="#all-bookings" aria-current="page" class="text-[#30271f] hover:text-[#604633]">Bookings</a>
                <a href="#upcoming-pickups" class="text-[#74695f] hover:text-[#30271f]">Upcoming pickups</a>
                <a href="{{ route('bakery.order.create') }}" class="text-[#74695f] hover:text-[#30271f]">Public booking page</a>
>>>>>>> 833adac (Railway)
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[#74695f] hover:text-[#30271f]">Log out</button>
                </form>
            </nav>
        </aside>

<<<<<<< HEAD
        <div class="min-w-0 flex-1 md:ml-64">
            <header class="border-b border-gray-200 bg-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
                    <div>
                        <h1 class="mt-1 text-2xl font-bold text-gray-900">Bookings</h1>
                    </div>
                    <a href="{{ route('bakery.order.create') }}"
                       class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                        Open booking page
                    </a>
                </div>
            </header>

        <main class="mx-auto max-w-7xl px-6 py-8">
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-gray-200 bg-white p-4 text-sm text-gray-700" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('booking'))
                <div class="mb-5 rounded-lg border border-gray-200 bg-white p-4 text-sm text-gray-700" role="alert">
                    {{ $errors->first('booking') }}
                </div>
            @endif

            <section aria-label="Order totals" class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['label' => 'Total orders', 'value' => $totalOrders],
                    ['label' => 'Pending', 'value' => $pendingOrders],
                    ['label' => 'Confirmed', 'value' => $confirmedOrders],
                    ['label' => 'Completed', 'value' => $completedOrders],
                ] as $metric)
                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-sm font-medium text-gray-500">{{ $metric['label'] }}</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-gray-900">{{ $metric['value'] }}</p>
                    </div>
                @endforeach
            </section>

            <!-- BOOKINGS -->
            <section>

                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <div class="mb-6">
                        <h3 class="mt-2 text-xl font-bold text-gray-900">
                            All bookings
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left">
                            <thead>
                                <tr class="border-b border-gray-200 text-xs uppercase tracking-wider text-gray-400">
                                    <th class="pb-3 font-semibold">Customer</th>
                                    <th class="pb-3 font-semibold">Order</th>
                                    <th class="pb-3 font-semibold">Contact</th>
                                    <th class="pb-3 font-semibold">Pickup</th>
                                    <th class="pb-3 font-semibold">Payment</th>
                                    <th class="pb-3 font-semibold">Status</th>
                                    <th class="pb-3 text-right font-semibold">Update</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($bookings as $booking)
                                    <tr class="border-b border-gray-100 text-sm text-gray-600 last:border-none">
                                        <td class="py-4 font-semibold text-gray-800">{{ $booking->customer->customer_name }}</td>
                                        <td class="py-4 font-semibold text-gray-800">
                                            {{ $booking->cakeProduct->cake_flavor }} - {{ $booking->cakeProduct->cake_size }}
                                            <span class="block text-xs font-normal text-gray-500">Quantity: {{ $booking->quantity }}</span>
                                            @if ($booking->customization?->custom_inscription)
                                                <span class="mt-1 block text-xs font-normal text-gray-500">Inscription: {{ $booking->customization->custom_inscription }}</span>
                                            @endif
                                            @if ($booking->customization?->special_instructions)
                                                <span class="mt-1 block max-w-xs whitespace-normal text-xs font-normal text-gray-500">Notes: {{ $booking->customization->special_instructions }}</span>
                                            @endif
                                        </td>
                                        <td class="py-4">{{ $booking->customer->contact_phone }}</td>
                                        <td class="py-4">{{ $booking->pickup_datetime->format('M j, Y g:i A') }}</td>
                                        <td class="py-4 text-xs">
                                            @if ($booking->payment)
                                                <span class="block">Deposit: ₱{{ number_format($booking->payment->total_deposit, 2) }}</span>
                                                <span class="block text-gray-500">Balance: ₱{{ number_format($booking->payment->balance_due, 2) }}</span>
                                                <span class="mt-1 block text-gray-500">{{ $booking->payment->payment_method }} · {{ ucfirst($booking->payment->payment_status) }}</span>
                                                @if ($booking->payment->payment_reference)
                                                    <span class="block text-gray-500">Ref: {{ $booking->payment->payment_reference }}</span>
                                                @endif
                                                @if ($booking->payment->payment_status === 'pending')
                                                    <form method="POST" action="{{ route('payments.verify', $booking->payment) }}" class="mt-2" onsubmit="return confirm('Have you confirmed receipt of this payment?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="font-semibold text-gray-700 underline underline-offset-2">Verify manually</button>
                                                    </form>
                                                @endif
                                            @else
                                                <span class="text-gray-500">No payment record</span>
                                            @endif
                                        </td>
                                        <td class="py-4">
                                            @php
                                                $statusClass = match($booking->order_status) {
                                                    'confirmed' => 'bg-gray-200 text-gray-800',
                                                    'pending' => 'bg-gray-100 text-gray-600',
                                                    'in_progress' => 'bg-gray-300 text-gray-800',
                                                    'ready_for_pickup' => 'bg-green-100 text-green-800',
                                                    'completed' => 'bg-green-100 text-green-800',
                                                    'cancelled' => 'bg-gray-100 text-gray-500',
                                                    default => 'bg-gray-100 text-gray-600',
                                                };
                                            @endphp
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                                {{ $booking->order_status === 'in_progress' ? 'Preparing' : ucwords(str_replace('_', ' ', $booking->order_status)) }}
                                            </span>
                                        </td>
                                        <td class="py-4 text-right">
                                            @if (! in_array($booking->order_status, ['completed', 'cancelled'], true))
                                                <form method="POST" action="{{ route('bookings.status', $booking) }}" class="flex items-center justify-end gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="order_status" aria-label="Update status for {{ $booking->customer->customer_name }}" class="max-w-36 rounded-md border border-gray-300 bg-white px-2 py-1.5 text-xs">
                                                        @foreach ([
                                                            'pending' => 'Pending',
                                                            'confirmed' => 'Confirmed',
                                                            'in_progress' => 'Preparing',
                                                            'ready_for_pickup' => 'Ready for Pickup',
                                                            'completed' => 'Completed',
                                                            'cancelled' => 'Cancelled',
                                                        ] as $statusValue => $statusLabel)
                                                            <option value="{{ $statusValue }}" @selected($booking->order_status === $statusValue)>{{ $statusLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="text-xs font-semibold text-gray-700 underline underline-offset-2 hover:text-gray-900">
                                                        Save
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-sm text-gray-500">No bookings have been placed yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $bookings->links() }}
                    </div>
                </div>

            </section>

            <!-- UPCOMING PICKUPS -->
            <section class="mt-6">

                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">
                        Schedule
                    </p>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">
                        Upcoming Pickups
                    </h3>

                    <div class="mt-6 space-y-4">
                        @forelse ($upcomingPickups as $pickup)
                            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-200 text-lg">
                                        
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $pickup['customer'] }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $pickup['cake'] }} · {{ $pickup['date'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">
                                        {{ $pickup['time'] }}
                                    </p>
                                    <span class="text-xs text-gray-500">
                                        {{ $pickup['type'] }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No upcoming pickups are scheduled.</p>
                        @endforelse
                    </div>
                </div>

            </section>

        </main>
=======
        <main class="mx-auto w-full max-w-6xl px-5 py-8 sm:py-12">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[.15em] text-[#8a7663]">Admin · {{ auth()->user()->name }}</p>
                <h1 class="mt-2 font-serif text-3xl font-normal text-[#30271f]">Bookings</h1>
            </div>
>>>>>>> 833adac (Railway)
        </div>

        @if (session('success'))
            <div class="mt-6 border-l-2 border-emerald-700 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('booking'))
            <div class="mt-6 border-l-2 border-rose-700 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                {{ $errors->first('booking') }}
            </div>
        @endif

        <div class="mt-8 grid grid-cols-2 border-y border-[#e8e2da] py-5">
            <div class="pr-5">
                <p class="text-xs text-[#74695f]">All bookings</p>
                <p class="mt-1 font-serif text-2xl">{{ number_format($bookings->total()) }}</p>
            </div>
            <div class="border-l border-[#e8e2da] pl-5">
                <p class="text-xs text-[#74695f]">Upcoming pickups</p>
                <p class="mt-1 font-serif text-2xl">{{ number_format(count($upcomingPickups)) }}</p>
            </div>
        </div>

        <section id="all-bookings" class="mt-9" aria-labelledby="bookings-heading">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="bookings-heading" class="font-serif text-2xl">All bookings</h2>
                <p class="text-xs text-[#74695f]">Review customer details and pickup status.</p>
            </div>
            <div class="mt-4 overflow-x-auto border-y border-[#e8e2da]">
                <table class="w-full min-w-[720px] text-left">
                    <thead>
                        <tr class="border-b border-[#e8e2da] text-[10px] uppercase tracking-[.12em] text-[#74695f]">
                            <th scope="col" class="py-3 pr-4 font-medium">Customer</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Cake</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Contact</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Pickup</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Status</th>
                            <th scope="col" class="py-3 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr class="border-b border-[#eee9e2] text-sm last:border-0">
                                <td class="py-4 pr-4 font-medium">{{ $booking->customer->customer_name }}</td>
                                <td class="py-4 pr-4">
                                    <span>{{ $booking->cakeProduct->cake_flavor }}</span>
                                    <span class="block text-xs text-[#74695f]">{{ $booking->cakeProduct->cake_size }}</span>
                                </td>
                                <td class="whitespace-nowrap py-4 pr-4 text-[#74695f]">{{ $booking->customer->contact_phone }}</td>
                                <td class="whitespace-nowrap py-4 pr-4 text-[#74695f]">{{ $booking->pickup_datetime->format('M j, Y · g:i A') }}</td>
                                <td class="py-4 pr-4">
                                    @php
                                        $statusClass = match ($booking->order_status) {
                                            'confirmed' => 'text-emerald-800',
                                            'pending' => 'text-amber-800',
                                            'in_progress' => 'text-sky-800',
                                            'cancelled' => 'text-stone-500',
                                            default => 'text-[#604633]',
                                        };
                                    @endphp
                                    <span class="text-xs font-medium {{ $statusClass }}">{{ ucwords(str_replace('_', ' ', $booking->order_status)) }}</span>
                                </td>
                                <td class="py-4 text-right">
                                    @if (in_array($booking->order_status, ['pending', 'confirmed'], true) && $booking->pickup_datetime->isFuture())
                                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs text-[#8b4a3c] underline underline-offset-4 hover:text-[#5d2f26]">Cancel</button>
                                        </form>
                                    @else
                                        <span class="text-[#aaa098]">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <p class="font-serif text-lg">No bookings yet</p>
                                    <p class="mt-1 text-sm text-[#74695f]">New customer orders will appear here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($bookings->hasPages())
                <div class="mt-4">{{ $bookings->links() }}</div>
            @endif
        </section>

        <section id="upcoming-pickups" class="mt-12 border-t border-[#e8e2da] pt-8" aria-labelledby="pickup-heading">
            <div>
                <p class="text-xs uppercase tracking-[.15em] text-[#8a7663]">Schedule</p>
                <h2 id="pickup-heading" class="mt-2 font-serif text-2xl">Upcoming pickups</h2>
            </div>
            <div class="mt-5 divide-y divide-[#e8e2da] border-y border-[#e8e2da]">
                @forelse ($upcomingPickups as $pickup)
                    <div class="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
                        <div>
                            <p class="font-medium">{{ $pickup['customer'] }}</p>
                            <p class="mt-1 text-xs text-[#74695f]">{{ $pickup['cake'] }} · {{ $pickup['date'] }}</p>
                        </div>
                        <p class="text-xs text-[#604633]">{{ $pickup['time'] }}</p>
                    </div>
                @empty
                    <p class="py-5 text-sm text-[#74695f]">No upcoming pickups are scheduled.</p>
                @endforelse
            </div>
        </section>
        </main>
    </div>
</body>
</html>

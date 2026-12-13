<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbf9f5">
    <title>The Artisan Oven | Cakes made for your moments</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="minimal-site">
    <aside class="minimal-sidebar" aria-label="Main sidebar">
        <a href="#home" class="minimal-brand" aria-label="The Artisan Oven home">
            <span class="minimal-mark" aria-hidden="true">A</span>
            <span>The Artisan Oven</span>
        </a>
        <nav class="minimal-nav" aria-label="Main navigation">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#cakes">Our Cakes</a>
            <a href="#custom-orders">Custom Orders</a>
            <a href="#contact">Contact</a>
            <a href="{{ route('login') }}">Login (Admin)</a>
        </nav>
    </aside>

<<<<<<< HEAD
<body class="bg-stone-50 text-stone-800 antialiased">
    <div class="min-h-screen md:flex">
        <aside class="border-b border-stone-200 bg-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:border-b-0 md:border-r">
            <div class="flex items-center justify-between px-4 py-3 md:block md:px-6 md:py-5">
                <div>
                    <a href="{{ route('home') }}" class="text-base font-semibold tracking-tight text-stone-900 md:text-lg">
                        Artisan Bakery
                    </a>
                    <p class="mt-1 hidden text-xs font-medium uppercase tracking-widest text-stone-400 md:block">Booking system</p>
                </div>
                <div class="flex items-center gap-3 md:hidden">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-stone-600">Admin bookings</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-stone-600">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600">Admin login</a>
                    @endauth
                </div>
=======
    <main>
        <section id="home" class="minimal-hero">
            <div class="minimal-hero-copy">
                <h1>Artisan Cakes</h1>
                <p>Browse our cakes or place a custom order.</p>
                <a class="minimal-button" href="#cakes">Explore Our Cakes</a>
>>>>>>> 833adac (Railway)
            </div>
            <img
                class="minimal-hero-image"
                src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=85"
                alt="A freshly decorated chocolate celebration cake"
                fetchpriority="high">
        </section>

<<<<<<< HEAD
            <nav aria-label="Booking navigation" class="flex gap-2 overflow-x-auto px-3 pb-2 md:flex-col md:px-3 md:py-4">
                <a href="{{ route('home') }}"
                   class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-stone-900">
                    Home
                </a>
                <a href="#booking-form" aria-current="page"
                   class="whitespace-nowrap rounded-lg bg-stone-100 px-3 py-2 text-sm font-semibold text-stone-900">
                    New booking
                </a>
                <a href="#pickup-time"
                   class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-stone-900">
                    Pickup times
                </a>
            </nav>

            <div class="hidden border-t border-stone-200 px-6 py-3 md:mt-auto md:block md:p-4">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                            Admin bookings
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="md:mt-4">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                        Admin login
                    </a>
                @endauth
            </div>
        </aside>

        <div class="min-w-0 flex-1 md:ml-64">
    <main id="booking-form" class="mx-auto max-w-5xl px-4 py-7 md:px-8 md:py-10">
        <div class="mb-7 rounded-2xl bg-stone-900 px-6 py-8 text-white md:px-9 md:py-10">
            <p class="text-xs font-medium uppercase tracking-widest text-stone-300">Handcrafted cakes made to order</p>
            <h1 class="mt-3 max-w-2xl text-3xl font-semibold tracking-tight md:text-4xl">Make every celebration sweeter</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-stone-200">Choose a cake, personalize the details, and reserve a pickup time in just a few steps.</p>
            <a href="#cake-gallery-title" class="mt-5 inline-flex rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-stone-900 transition hover:bg-stone-100">
                Explore cakes
            </a>
        </div>

        <section aria-labelledby="cake-gallery-title" class="mb-8">
            <div class="mb-3">
                <h2 id="cake-gallery-title" class="text-lg font-semibold text-stone-900">Choose your cake</h2>
                <p class="mt-1 text-sm text-stone-600">Select a cake to add it to your booking.</p>
            </div>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                @foreach($cakes as $cake)
                    @php
                        $cakeImage = $cake->imagePath();
                    @endphp
                    <button
                        type="button"
                        data-cake-choice="{{ $cake->cake_product_id }}"
                        aria-pressed="{{ old('cake_product_id') == $cake->cake_product_id ? 'true' : 'false' }}"
                        class="overflow-hidden rounded-xl border border-stone-200 bg-white text-left transition hover:border-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-500">
                        <img
                            src="{{ asset($cakeImage) }}"
                            alt="{{ $cake->cake_flavor }}"
                            class="aspect-[3/2] w-full object-cover"
                            loading="lazy">
                        <span class="block p-3">
                            <span class="block text-sm font-semibold text-stone-900">{{ $cake->cake_flavor }}</span>
                            <span class="mt-1 block text-xs text-stone-600">
                                {{ $cake->cake_size }} · ₱{{ number_format($cake->base_price, 2) }}
                            </span>
                        </span>
                    </button>
                @endforeach
=======
        <section id="about" class="minimal-section minimal-about">
            <div>
                <h2>About</h2>
                <p>We bake cakes to order. Choose from our catalog or add your preferences to a custom booking.</p>
>>>>>>> 833adac (Railway)
            </div>
        </section>

        <section id="cakes" class="minimal-section">
            <div class="minimal-section-heading">
                <h2>Our cakes</h2>
            </div>

            @if ($cakes->isNotEmpty())
                <div class="minimal-cake-grid">
                    @foreach ($cakes as $cake)
                        <article class="minimal-cake">
                            <p class="minimal-eyebrow">{{ $cake->cake_size }}</p>
                            <h3>{{ $cake->cake_flavor }}</h3>
                            <p class="minimal-cake-description">Baked fresh and finished by hand.</p>
                            <p class="minimal-price">₱{{ number_format($cake->base_price, 2) }}</p>
                            <details>
                                <summary>View Details</summary>
                                <p>{{ $cake->cake_flavor }} · {{ $cake->cake_size }}. Add your inscription and decorations when booking.</p>
                            </details>
                            <button type="button" class="minimal-button minimal-button-small" data-book-cake="{{ $cake->cake_product_id }}">Book This Cake</button>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="minimal-empty">Our cake list is being prepared. Please check back soon.</p>
            @endif
        </section>

        <section id="custom-orders" class="minimal-section minimal-booking">
            <div class="minimal-section-heading">
                <h2>Custom cake booking</h2>
                <p>Share your details and choose an available pickup time.</p>
            </div>

            @if (session('success'))
                <div role="status" class="minimal-alert minimal-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="minimal-alert minimal-error">
                    <p>Please review your booking details.</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bakery.order.store') }}" method="POST" class="minimal-booking-form">
                @csrf
                <div class="minimal-fields">
                    <div class="minimal-form-section">
                        <h3>Your details</h3>
                        <div class="minimal-field-grid">
                            <div>
                                <label for="customer_name">Customer name</label>
                                <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" autocomplete="name" maxlength="255" required placeholder="Your name">
                                @error('customer_name')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="contact_phone">Contact number</label>
                                <input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" autocomplete="tel" maxlength="20" required placeholder="09XX XXX XXXX">
                                @error('contact_phone')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="minimal-form-section">
                        <h3>Cake details</h3>
                        <div class="minimal-form-stack">
                            <div>
                                <label for="cake">Cake and size</label>
                                <select id="cake" name="cake_product_id" required>
                                    <option value="">Choose a cake</option>
                                    @foreach ($cakes as $cake)
                                        <option value="{{ $cake->cake_product_id }}" data-price="{{ $cake->base_price }}" @selected(old('cake_product_id') == $cake->cake_product_id)>
                                            {{ $cake->cake_flavor }} · {{ $cake->cake_size }} · ₱{{ number_format($cake->base_price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('cake_product_id')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="custom_inscription">Custom inscription <span>(optional)</span></label>
                                <input id="custom_inscription" name="custom_inscription" type="text" value="{{ old('custom_inscription') }}" maxlength="100" placeholder="e.g. Happy Birthday!">
                                @error('custom_inscription')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="minimal-field-grid">
                                <div>
                                    <label for="decorations">Additional decorations</label>
                                    <select id="decorations" name="add_on_decorations">
                                        <option value="">No decorations</option>
                                        @foreach (['Flowers', 'Chocolate Drip', 'Fondant Design', 'Birthday Topper'] as $decoration)
                                            <option value="{{ $decoration }}" @selected(old('add_on_decorations') === $decoration)>{{ $decoration }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="addon">Add-on price (₱)</label>
                                    <input id="addon" name="add_on_price" type="number" value="{{ old('add_on_price', 0) }}" min="0" step="0.01" inputmode="decimal" required>
                                    @error('add_on_price')<p class="field-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

<<<<<<< HEAD
                    <!-- CUSTOMER INFORMATION -->
                    <h2 class="mb-4 text-base font-semibold text-stone-900">Your details</h2>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label for="customer-name" class="mb-1.5 block text-sm font-medium text-stone-700">
                                Customer Name
                            </label>

                            <input type="text"
                                id="customer-name"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                placeholder="Enter your name"
                                maxlength="255"
                                required
                                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        </div>

                        <div>
                            <label for="contact-phone" class="mb-1.5 block text-sm font-medium text-stone-700">
                                Contact Number
                            </label>

                            <input type="tel"
                                id="contact-phone"
                                name="contact_phone"
                                value="{{ old('contact_phone') }}"
                                placeholder="09XXXXXXXXX"
                                inputmode="numeric"
                                pattern="09[0-9]{9}"
                                minlength="11"
                                maxlength="11"
                                title="Enter an 11-digit number starting with 09."
                                required
                                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        </div>

                    </div>

                    <hr class="my-6 border-stone-200">

                    <!-- CAKE DETAILS -->
                    <h2 class="mb-4 text-base font-semibold text-stone-900">Cake</h2>

                    <div class="mb-5">
                        <label class="mb-1.5 block text-sm font-medium text-stone-700">
                            Cake and size
                        </label>

                        <select name="cake_product_id"
                            id="cake"
                            required
                            class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">

                            <option value="">Choose a cake</option>

                            @foreach($cakes as $cake)
                                <option
                                    value="{{ $cake->cake_product_id }}"
                                    data-price="{{ $cake->base_price }}"
                                    {{ old('cake_product_id', request()->integer('cake_product_id')) == $cake->cake_product_id ? 'selected' : '' }}>

                                    {{ $cake->cake_flavor }}
                                    - {{ $cake->cake_size }}
                                    (₱{{ number_format($cake->base_price, 2) }})

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mb-5">
                        <label for="quantity" class="mb-1.5 block text-sm font-medium text-stone-700">Quantity</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}"
                            min="1" max="20" step="1" inputmode="numeric" required
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        <p class="mt-1.5 text-xs text-stone-500">Enter a whole number from 1 to 20.</p>
                        @error('quantity')
                            <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="custom-inscription" class="mb-1.5 block text-sm font-medium text-stone-700">
                            Custom Inscription
                        </label>

                        <input type="text"
                            id="custom-inscription"
                            name="custom_inscription"
                            value="{{ old('custom_inscription') }}"
                            maxlength="100"
                            placeholder="Example: Happy Birthday!"
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-stone-700">
                                Decorations
                            </label>

                            <select name="add_on_decorations"
                                id="add-on-decorations"
                                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">

                                <option value="">No decorations</option>

                                <option value="Flowers"
                                    {{ old('add_on_decorations') == 'Flowers' ? 'selected' : '' }}>
                                    Flowers
                                </option>

                                <option value="Chocolate Drip"
                                    {{ old('add_on_decorations') == 'Chocolate Drip' ? 'selected' : '' }}>
                                    Chocolate Drip
                                </option>

                                <option value="Fondant Design"
                                    {{ old('add_on_decorations') == 'Fondant Design' ? 'selected' : '' }}>
                                    Fondant Design
                                </option>

                                <option value="Birthday Topper"
                                    {{ old('add_on_decorations') == 'Birthday Topper' ? 'selected' : '' }}>
                                    Birthday Topper
                                </option>

                            </select>
                        </div>

                        <div>
                            <label for="addon" class="mb-1.5 block text-sm font-medium text-stone-700">
                                Add-on Price per cake (₱)
                            </label>

                            <input type="number"
                                name="add_on_price"
                                id="addon"
                                value="{{ old('add_on_price', 0) }}"
                                min="0"
                                step="0.01"
                                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        </div>

                    </div>

                    <div class="mt-5">
                        <label for="special-instructions" class="mb-1.5 block text-sm font-medium text-stone-700">
                            Special instructions
                        </label>
                        <textarea id="special-instructions" name="special_instructions" rows="3" maxlength="2000"
                            placeholder="Share any additional details for your order"
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">{{ old('special_instructions') }}</textarea>
                    </div>

                    <!-- PICKUP -->
                    <div class="mt-5">
                        <label for="pickup-time" class="mb-1.5 block text-sm font-medium text-stone-700">
                            Available pickup date and time
                        </label>

                        <input
                            type="datetime-local"
                            id="pickup-time"
                            name="pickup_datetime"
                            value="{{ old('pickup_datetime') }}"
                            min="{{ $pickupSlots[0]['value'] ?? '' }}"
                            max="{{ ! empty($pickupSlots) ? $pickupSlots[count($pickupSlots) - 1]['value'] : '' }}"
                            step="3600"
                            required
                            @if (count($pickupSlots) === 0) disabled @endif
                            class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        <p class="mt-2 text-xs text-stone-500">Pick an available hourly slot from 9:00 AM to 4:00 PM, Monday to Saturday.</p>
                        @if (count($pickupSlots) === 0)
                            <p class="mt-2 text-sm text-stone-500">No pickup times are currently available.</p>
                        @endif
                    </div>

                    <hr class="my-6 border-stone-200">

                    <!-- PAYMENT -->
                    <h2 class="mb-4 text-base font-semibold text-stone-900">Deposit</h2>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-stone-700">
                            Requested deposit amount (₱)
                        </label>

                        <input type="number"
                            name="total_deposit"
                            id="deposit"
                            value="{{ old('total_deposit') }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        <p class="mt-1.5 text-xs text-stone-500">
                            The minimum deposit is 50% of the total and is calculated automatically. You may pay more, up to the full total.
                        </p>
                    </div>

                    <div class="mt-5">
                        <label for="payment-method" class="mb-1.5 block text-sm font-medium text-stone-700">
                            Intended payment method
                        </label>
                        <select id="payment-method" name="payment_method" required
                            class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                            @foreach (['Cash', 'GCash', 'Bank Transfer'] as $method)
                                <option value="{{ $method }}" @selected(old('payment_method', 'Cash') === $method)>{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-5">
                        <label for="payment-reference" class="mb-1.5 block text-sm font-medium text-stone-700">
                            Payment reference <span class="font-normal text-stone-500">(optional)</span>
                        </label>
                        <input id="payment-reference" name="payment_reference" value="{{ old('payment_reference') }}"
                            maxlength="100" autocomplete="off"
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        <p class="mt-1.5 text-xs text-stone-500">If you have already transferred the deposit, include its reference. No payment is processed on this website; staff will verify any transfer manually.</p>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit"
                        class="mt-6 w-full rounded-md bg-stone-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">
                        Place booking
                    </button>

                </form>

            </section>

            <!-- ORDER SUMMARY -->
            <aside class="h-fit rounded-xl border border-stone-200 bg-white p-5 md:sticky md:top-6">

                <h2 class="mb-5 text-base font-semibold text-stone-900">Summary</h2>

                <div class="space-y-4 rounded-lg bg-stone-50 p-4">

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Quantity</span>
                        <strong id="orderQuantity">1</strong>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Base Price</span>
                        <strong id="basePrice">₱0.00</strong>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Add-on Price</span>
                        <strong id="addonPrice">₱0.00</strong>
                    </div>

                    <hr class="border-gray-200">

                    <div class="flex justify-between font-bold text-gray-900">
                        <span>Total Price</span>
                        <span id="totalPrice">₱0.00</span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Minimum 50% Deposit</span>
                        <strong id="minimumDeposit">₱0.00</strong>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Your Deposit</span>
                        <strong id="depositAmount">₱0.00</strong>
                    </div>

                    <hr class="border-gray-200">

                    <div class="rounded-md bg-white p-3">
                        <p class="text-sm font-medium text-stone-600">
                            Balance due
                        </p>

                        <p class="mt-1 text-2xl font-semibold tracking-tight text-stone-900"
                            id="balanceDue">
                            ₱0 
                        </p>
                    </div>

                    <div id="depositMessage"
                        class="rounded-md bg-white p-3 text-sm text-stone-600">

                        Select your order.

=======
                    <div class="minimal-form-section">
                        <h3>Pickup and deposit</h3>
                        <div class="minimal-form-stack">
                            <div>
                                <label for="pickup-time">Pickup date and time</label>
                                <select id="pickup-time" name="pickup_datetime" required @if (count($pickupSlots) === 0) disabled @endif>
                                    <option value="">Choose an available pickup time</option>
                                    @foreach ($pickupSlots as $slot)
                                        <option value="{{ $slot['value'] }}" @selected(old('pickup_datetime') === $slot['value'])>{{ $slot['label'] }}</option>
                                    @endforeach
                                </select>
                                @if (count($pickupSlots) === 0)
                                    <p class="minimal-help">No pickup times are currently available.</p>
                                @endif
                                @error('pickup_datetime')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="deposit">Total deposit (₱)</label>
                                <input id="deposit" name="total_deposit" type="number" value="{{ old('total_deposit') }}" min="0" step="0.01" inputmode="decimal" required>
                                <p class="minimal-help">At least 50% is due as a deposit. The remainder is due at pickup.</p>
                                @error('total_deposit')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
>>>>>>> 833adac (Railway)
                    </div>

                    <button type="submit" class="minimal-button">Place booking</button>
                </div>

                <aside class="minimal-summary" aria-label="Order summary">
                    <h3>Order summary</h3>
                    <p class="minimal-summary-row"><span>Cake</span><strong id="summaryCake">Choose a cake</strong></p>
                    <p class="minimal-summary-row"><span>Base price</span><strong id="basePrice">₱0.00</strong></p>
                    <p class="minimal-summary-row"><span>Add-on price</span><strong id="addonPrice">₱0.00</strong></p>
                    <p class="minimal-summary-row minimal-summary-total"><span>Total</span><strong id="totalPrice">₱0.00</strong></p>
                    <p class="minimal-summary-row"><span>Minimum deposit</span><strong id="minimumDeposit">₱0.00</strong></p>
                    <p class="minimal-summary-row"><span>Your deposit</span><strong id="depositAmount">₱0.00</strong></p>
                    <p class="minimal-summary-balance"><span>Remaining balance</span><strong id="balanceDue">₱0.00</strong></p>
                    <p id="depositMessage" class="minimal-help" role="status">Choose a cake to see your estimate.</p>
                </aside>
            </form>
        </section>

        <section id="contact" class="minimal-contact">
            <div>
                <h2>Contact</h2>
                <p>Include your contact number with your booking so we can follow up about your order.</p>
                <p class="minimal-hours">Pickup hours: Monday–Saturday, 9:00 AM–5:00 PM</p>
            </div>
            <a href="#custom-orders" class="minimal-text-link">Place a booking</a>
        </section>
    </main>

<<<<<<< HEAD

        </div>
    </div>

    <script>
        const cake = document.getElementById('cake');
        const addon = document.getElementById('addon');
        const deposit = document.getElementById('deposit');
        const quantity = document.getElementById('quantity');
        const cakeChoices = document.querySelectorAll('[data-cake-choice]');
        let depositWasManuallyChanged = deposit.value !== '';
        const money = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
        });

        function updateCakeChoices() {
            cakeChoices.forEach((choice) => {
                const selected = choice.dataset.cakeChoice === cake.value;

                choice.setAttribute('aria-pressed', String(selected));
                choice.classList.toggle('ring-2', selected);
                choice.classList.toggle('ring-stone-700', selected);
            });
        }

        function calculateTotal() {
            const selectedCake = cake.options[cake.selectedIndex];
            const count = quantity.value === '' ? 1 : Number(quantity.value);
            const base = Number(selectedCake.dataset.price || 0) * count;
            const extra = Math.max(Number(addon.value) || 0, 0) * count;
            const total = base + extra;
            const minimum = Math.ceil(Math.round(total * 100) / 2) / 100;

            if (!depositWasManuallyChanged && total > 0) {
                deposit.value = minimum.toFixed(2);
            }

            const payment = Math.max(Number(deposit.value) || 0, 0);
            deposit.min = minimum.toFixed(2);
            deposit.max = total.toFixed(2);

            document.getElementById('basePrice').textContent = money.format(base);
            document.getElementById('addonPrice').textContent = money.format(extra);
            document.getElementById('orderQuantity').textContent = String(count);
            document.getElementById('totalPrice').textContent = money.format(total);
            document.getElementById('minimumDeposit').textContent = money.format(minimum);
            document.getElementById('depositAmount').textContent = money.format(payment);
            document.getElementById('balanceDue').textContent = money.format(Math.max(total - payment, 0));
            updateCakeChoices();

            const message = document.getElementById('depositMessage');
            message.className = 'text-sm p-3 rounded-lg';

            if (!cake.value) {
                message.textContent = 'Select a cake to calculate your order.';
                message.classList.add('bg-gray-100', 'text-gray-600');
            } else if (payment < minimum) {
                message.textContent = 'Your deposit must be at least 50% of the total price.';
                message.classList.add('bg-amber-100', 'text-amber-800');
            } else if (payment > total) {
                message.textContent = 'Your deposit cannot exceed the total price.';
                message.classList.add('bg-red-100', 'text-red-700');
            } else {
                message.textContent = 'Your deposit meets the minimum requirement.';
                message.classList.add('bg-green-100', 'text-green-700');
            }
        }

        function normalizeQuantity() {
            if (quantity.value === '') {
                return;
            }

            const value = Number(quantity.value);

            if (!Number.isFinite(value)) {
                quantity.value = '1';
                return;
            }

            quantity.value = String(Math.min(Math.max(Math.trunc(value), 1), 20));
        }

        cake.addEventListener('change', calculateTotal);
        addon.addEventListener('input', calculateTotal);
        quantity.addEventListener('input', () => {
            normalizeQuantity();
            calculateTotal();
        });
        quantity.addEventListener('change', () => {
            normalizeQuantity();
            calculateTotal();
        });
        deposit.addEventListener('input', () => {
            depositWasManuallyChanged = true;
            normalizeQuantity();
            calculateTotal();
        });
        cakeChoices.forEach((choice) => {
            choice.addEventListener('click', () => {
                cake.value = choice.dataset.cakeChoice;
                cake.dispatchEvent(new Event('change', { bubbles: true }));
                document.getElementById('cake').scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
        calculateTotal();
    </script>
=======
    <footer class="minimal-footer">
        <a href="#home" class="minimal-brand"><span class="minimal-mark" aria-hidden="true">A</span><span>The Artisan Oven</span></a>
        <a href="{{ route('login') }}">Admin login</a>
    </footer>
>>>>>>> 833adac (Railway)
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cake->cake_flavor }} | Artisan Bakery</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[#fbf8f3] text-stone-900 antialiased">
    <header class="border-b border-stone-200/80">
        <nav aria-label="Main navigation" class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">
            <a href="{{ route('home') }}" class="font-serif text-xl font-semibold">Artisan Bakery</a>
            <a href="{{ route('bakery.order.create', ['cake_product_id' => $cake->getKey()]) }}" class="rounded-full bg-[#743f2b] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#5e3020]">
                Order a cake
            </a>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-10 sm:px-8 sm:py-16">
        <a href="{{ route('home') }}" class="text-sm font-medium text-[#743f2b] hover:text-[#5e3020]">← Back to all cakes</a>

        <section class="mt-6 grid items-center gap-8 rounded-[2rem] border border-stone-200 bg-white p-4 shadow-sm sm:p-8 lg:grid-cols-2 lg:gap-12">
            <img src="{{ asset($cake->imagePath()) }}" alt="{{ $cake->cake_flavor }}" class="aspect-[4/3] w-full rounded-[1.5rem] object-cover">
            <div class="px-2 py-4 sm:px-4">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#9b684d]">Freshly baked to order</p>
                <h1 class="mt-3 font-serif text-4xl font-medium sm:text-5xl">{{ $cake->cake_flavor }}</h1>
                <p class="mt-4 leading-7 text-stone-600">{{ $cake->description() }}</p>
                <dl class="mt-7 space-y-3 border-y border-stone-200 py-5">
                    <div class="flex justify-between gap-4">
                        <dt class="text-sm text-stone-500">Size</dt>
                        <dd class="text-sm font-semibold">{{ $cake->cake_size }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-sm text-stone-500">Price</dt>
                        <dd class="text-sm font-semibold">₱{{ number_format($cake->base_price, 2) }}</dd>
                    </div>
                </dl>
                <a href="{{ route('bakery.order.create', ['cake_product_id' => $cake->getKey()]) }}" class="mt-7 inline-flex rounded-full bg-[#743f2b] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#5e3020]">
                    Book this cake
                </a>
            </div>
        </section>
    </main>
</body>
</html>

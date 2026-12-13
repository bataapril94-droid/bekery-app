<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $editing ? 'Edit cake' : 'Add a cake' }} | Artisan Bakery</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-stone-50 text-stone-800 antialiased">
    <main class="mx-auto max-w-xl px-5 py-10 sm:py-16">
        <a href="{{ route('admin.cakes.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">← Back to cake catalog</a>
        <section class="mt-5 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-stone-400">Cake catalog</p>
            <h1 class="mt-2 text-2xl font-bold text-stone-900">{{ $editing ? 'Edit cake' : 'Add a cake' }}</h1>
            <p class="mt-2 text-sm text-stone-600">Enter the cake details and price shown to customers.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ $editing ? route('admin.cakes.update', $cake) : route('admin.cakes.store') }}" class="mt-6 space-y-5">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div>
                    <label for="cake_flavor" class="mb-1.5 block text-sm font-medium text-stone-700">Cake name / flavor</label>
                    <input id="cake_flavor" name="cake_flavor" value="{{ old('cake_flavor', $cake->cake_flavor) }}" required maxlength="255"
                           class="w-full rounded-lg border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                </div>
                <div>
                    <label for="cake_size" class="mb-1.5 block text-sm font-medium text-stone-700">Size</label>
                    <input id="cake_size" name="cake_size" value="{{ old('cake_size', $cake->cake_size) }}" required maxlength="255" placeholder="8 inches"
                           class="w-full rounded-lg border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                </div>
                <div>
                    <label for="base_price" class="mb-1.5 block text-sm font-medium text-stone-700">Base price (₱)</label>
                    <input id="base_price" name="base_price" type="number" min="0.01" max="99999999.99" step="0.01"
                           value="{{ old('base_price', $cake->base_price) }}" required
                           class="w-full rounded-lg border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                </div>
                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">
                    {{ $editing ? 'Save changes' : 'Add cake to catalog' }}
                </button>
            </form>
        </section>
    </main>
</body>
</html>

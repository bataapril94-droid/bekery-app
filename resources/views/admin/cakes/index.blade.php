<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage cakes | Artisan Bakery</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-stone-50 text-stone-800 antialiased">
    <div class="min-h-screen md:flex">
        <aside class="border-b border-stone-200 bg-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:border-b-0 md:border-r">
            <div class="px-6 py-5">
                <a href="{{ route('home') }}" class="font-serif text-lg font-semibold text-stone-900">Artisan Bakery</a>
                <p class="mt-1 text-xs font-medium uppercase tracking-widest text-stone-400">Admin panel</p>
            </div>
            <nav aria-label="Admin navigation" class="flex gap-2 overflow-x-auto px-4 pb-4 md:flex-col md:px-3 md:py-4">
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50">Bookings</a>
                <a href="{{ route('admin.cakes.index') }}" aria-current="page" class="rounded-lg bg-stone-100 px-3 py-2.5 text-sm font-semibold text-stone-900">Manage cakes</a>
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50">Public homepage</a>
            </nav>
            <div class="hidden border-t border-stone-200 p-4 md:mt-auto md:block">
                <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="text-sm font-medium text-stone-600 hover:text-stone-900">Log out</button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 flex-1 p-5 md:ml-64 md:p-8">
            <div class="mx-auto max-w-6xl">
                <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-stone-400">Catalog</p>
                        <h1 class="mt-2 text-2xl font-bold text-stone-900">Manage cakes</h1>
                    </div>
                    <a href="{{ route('admin.cakes.create') }}" class="rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-700">Add a cake</a>
                </header>

                @if (session('success'))
                    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white">
                    <table class="min-w-full text-left">
                        <thead>
                            <tr class="border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                                <th class="px-5 py-3 font-semibold">Cake</th>
                                <th class="px-5 py-3 font-semibold">Size</th>
                                <th class="px-5 py-3 font-semibold">Price</th>
                                <th class="px-5 py-3 font-semibold">Bookings</th>
                                <th class="px-5 py-3 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cakes as $cake)
                                <tr class="border-b border-stone-100 text-sm last:border-none">
                                    <td class="px-5 py-4 font-semibold text-stone-900">{{ $cake->cake_flavor }}</td>
                                    <td class="px-5 py-4 text-stone-600">{{ $cake->cake_size }}</td>
                                    <td class="px-5 py-4 text-stone-600">₱{{ number_format($cake->base_price, 2) }}</td>
                                    <td class="px-5 py-4 text-stone-600">{{ $cake->bakery_orders_count }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.cakes.edit', $cake) }}" class="font-medium text-stone-700 underline underline-offset-2">Edit</a>
                                            <form method="POST" action="{{ route('admin.cakes.destroy', $cake) }}" onsubmit="return confirm('Remove this cake from the catalog?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-700 underline underline-offset-2">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-stone-500">No cakes are in the catalog yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $cakes->links() }}</div>
            </div>
        </main>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Custom Bakery Booking</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-[#fbf8f3] text-gray-800 antialiased">
    <header class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-serif font-semibold text-gray-900">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#743f2b] text-white">A</span>
                Artisan Bakery
            </a>
            <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-[#743f2b]">
                Back to homepage
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-md px-6 py-12 sm:py-16">
        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-[0_20px_60px_-40px_rgba(74,49,34,0.35)] sm:p-9">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </section>
    </main>

</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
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
=======
    <meta name="theme-color" content="#fbf9f5">
    <title>@yield('title') | The Artisan Oven</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @livewireStyles
</head>
<body class="min-h-screen bg-[#fbf9f5] text-[#30271f] antialiased">
    <header class="border-b border-[#e8e2da] bg-[#fbf9f5]">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-5">
            <a href="{{ route('bakery.order.create') }}" class="font-serif text-lg font-semibold text-[#30271f]">
                The Artisan Oven
            </a>
            <a href="{{ route('bakery.order.create') }}" class="text-sm text-[#74695f] hover:text-[#30271f]">
                Back to bakery
>>>>>>> 833adac (Railway)
            </a>
        </div>
    </header>

<<<<<<< HEAD
    <main class="mx-auto max-w-md px-6 py-12 sm:py-16">
        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-[0_20px_60px_-40px_rgba(74,49,34,0.35)] sm:p-9">
=======
    <main class="mx-auto max-w-md px-5 py-12 sm:py-20">
        <section class="border border-[#e8e2da] bg-white p-6 sm:p-9">
>>>>>>> 833adac (Railway)
            @if (session('status'))
                <div class="mb-6 border-l-2 border-emerald-700 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 border-l-2 border-rose-700 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                    <p class="font-medium">
                        @if (request()->routeIs('login'))
                            Sign-in failed. Check your email and password, then try again.
                        @else
                            Please review the following:
                        @endif
                    </p>
                    @if (! request()->routeIs('login'))
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            @yield('content')

            <p class="mt-7 border-t border-[#e8e2da] pt-5 text-center text-xs text-[#74695f]">
                <a href="{{ route('bakery.order.create') }}" class="underline underline-offset-4 hover:text-[#30271f]">Return to the bakery</a>
            </p>
        </section>
    </main>

</body>
</html>

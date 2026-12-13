@extends('layouts.auth')

@section('title', 'Log in')

@section('content')
<<<<<<< HEAD
    <div class="mb-7 text-center">
        <span class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#f2e7dc] font-serif text-xl font-semibold text-[#743f2b]">A</span>
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#9b684d]">Artisan Bakery</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-gray-900">Admin login</h1>
        <p class="mt-2 text-sm leading-6 text-gray-600">Welcome back. Sign in to manage bakery bookings.</p>
=======
    <div class="mb-7">
        <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#9a7560]">Admin access</p>
        <h2 class="mt-3 font-serif text-3xl font-semibold text-[#432c20]">Admin login</h2>
        <p class="mt-2 text-sm leading-6 text-[#806e60]">Sign in to manage bakery bookings and pickup times.</p>
>>>>>>> 833adac (Railway)
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   autocomplete="email" placeholder="email@example.com"
                   class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-stone-400 focus:border-[#743f2b] focus:ring-2 focus:ring-[#743f2b]/15">
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-[#743f2b] focus:ring-2 focus:ring-[#743f2b]/15">
        </div>

<<<<<<< HEAD
        <div class="flex items-center justify-between gap-4">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                       class="h-4 w-4 rounded border-stone-300 text-[#743f2b] focus:ring-[#743f2b]">
                Remember me
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-medium text-[#743f2b] underline underline-offset-2 hover:text-[#5e3020]">
=======
        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
            <flux:checkbox name="remember" label="Remember me" :checked="old('remember')" />
            <a href="{{ route('password.request') }}" class="text-sm font-medium text-[#765b4a] underline decoration-[#cdb49f] underline-offset-4 transition hover:text-[#38251a]">
>>>>>>> 833adac (Railway)
                Forgot password?
            </a>
        </div>

<<<<<<< HEAD
        <button type="submit" class="w-full rounded-lg bg-[#743f2b] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#5e3020] focus:outline-none focus:ring-2 focus:ring-[#743f2b] focus:ring-offset-2">
            Sign in
=======
        <button type="submit" class="w-full rounded-full bg-[#553729] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#3f291f] focus:outline-none focus:ring-2 focus:ring-[#9a7560] focus:ring-offset-2">
            Log in to admin
>>>>>>> 833adac (Railway)
        </button>
    </form>
@endsection

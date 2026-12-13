@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[.15em] text-[#8a7663]">Account access</p>
        <h1 class="mt-2 font-serif text-3xl font-normal text-[#30271f]">Reset your password</h1>
        <p class="mt-2 text-sm text-[#74695f]">Enter your email and we’ll send a reset link.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   autocomplete="email" placeholder="email@example.com"
                   class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-stone-400 focus:border-[#743f2b] focus:ring-2 focus:ring-[#743f2b]/15">
        </div>

        <button type="submit" class="w-full rounded-lg bg-[#743f2b] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#5e3020] focus:outline-none focus:ring-2 focus:ring-[#743f2b] focus:ring-offset-2">
            Email password reset link
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#74695f]">
        <a href="{{ route('login') }}" class="font-semibold text-[#604633] underline underline-offset-4">Return to login</a>
    </p>
@endsection

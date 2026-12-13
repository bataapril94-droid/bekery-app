@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[.15em] text-[#8a7663]">Account access</p>
        <h1 class="mt-2 font-serif text-3xl font-normal text-[#30271f]">Choose a new password</h1>
        <p class="mt-2 text-sm text-[#74695f]">Enter and confirm your new password below.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email', request('email')) }}" required
                   autocomplete="email"
                   class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-[#743f2b] focus:ring-2 focus:ring-[#743f2b]/15">
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">New password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                   class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-[#743f2b] focus:ring-2 focus:ring-[#743f2b]/15">
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Confirm new password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-[#743f2b] focus:ring-2 focus:ring-[#743f2b]/15">
        </div>

        <button type="submit" class="w-full rounded-lg bg-[#743f2b] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#5e3020] focus:outline-none focus:ring-2 focus:ring-[#743f2b] focus:ring-offset-2">
            Reset password
        </button>
    </form>
@endsection

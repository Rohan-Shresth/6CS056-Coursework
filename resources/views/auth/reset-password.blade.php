@extends('layouts.auth')

@section('title', 'Choose a new password')

@section('content')
    <section class="w-full max-w-[430px] rounded-2xl border border-white/5 bg-ink px-5 py-7 shadow-2xl shadow-black/40 sm:px-6 sm:py-8" aria-labelledby="reset-heading">
        <x-auth.brand />
        <p class="mb-1 mt-6 text-xs font-bold uppercase tracking-wide text-brand">Account recovery</p>
        <h1 id="reset-heading" class="font-display text-[34px] font-extrabold uppercase leading-none tracking-tight">Choose a new password</h1>

        <form method="POST" action="{{ route('password.store') }}" class="mt-5 space-y-3.5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-auth.field name="email" label="Email" type="email" icon="mail" placeholder="name@example.com" autocomplete="email" />
            @error('email') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
            <x-auth.field name="password" label="New password" type="password" icon="lock" placeholder="At least 8 characters" autocomplete="new-password" toggleable />
            @error('password') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
            <x-auth.field name="password_confirmation" label="Confirm password" type="password" icon="lock" placeholder="Type it again" autocomplete="new-password" toggleable />
            <x-auth.button type="submit">Update password</x-auth.button>
        </form>

        <p class="mt-5 text-center text-xs text-zinc-400"><a href="{{ route('login') }}" class="font-semibold text-brand hover:text-rose-300">Back to log in</a></p>
    </section>
@endsection

@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
    <section class="w-full max-w-[430px] rounded-2xl border border-white/5 bg-ink px-5 py-7 shadow-2xl shadow-black/40 sm:px-6 sm:py-8" aria-labelledby="forgot-heading">
        <x-auth.brand />
        <p class="mb-1 mt-6 text-xs font-bold uppercase tracking-wide text-brand">Account recovery</p>
        <h1 id="forgot-heading" class="font-display text-[34px] font-extrabold uppercase leading-none tracking-tight">Forgot password?</h1>
        <p class="mt-2 text-sm text-zinc-400">Enter your account email and we’ll prepare a secure reset link.</p>

        @if (session('status'))
            <p role="status" class="mt-5 rounded-lg border border-brand/40 bg-brand/10 px-3 py-2 text-xs leading-5 text-rose-200">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-5 space-y-3.5">
            @csrf
            <x-auth.field name="email" label="Email" type="email" icon="mail" placeholder="name@example.com" autocomplete="email" />
            @error('email') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
            <x-auth.button type="submit">Send reset link</x-auth.button>
        </form>

        <p class="mt-5 text-center text-xs text-zinc-400"><a href="{{ route('login') }}" class="font-semibold text-brand hover:text-rose-300">Back to log in</a></p>
    </section>
@endsection

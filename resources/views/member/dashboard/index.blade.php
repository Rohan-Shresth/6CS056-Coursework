@extends('layouts.auth')

@section('title', 'Member dashboard')

@section('content')
    <section class="w-full max-w-[430px] rounded-2xl border border-white/5 bg-ink px-5 py-7 shadow-2xl shadow-black/40 sm:px-6 sm:py-8">
        <x-auth.brand />
        @if (session('status'))
            <p role="status" class="mt-5 rounded-lg border border-brand/40 bg-brand/10 px-3 py-2 text-xs text-rose-200">{{ session('status') }}</p>
        @endif
        <p class="mb-1 mt-6 text-xs font-bold uppercase tracking-wide text-brand">Member access</p>
        <h1 class="font-display text-[34px] font-extrabold uppercase leading-none tracking-tight">Welcome, {{ $user->name }}.</h1>
        <p class="mt-2 text-sm text-zinc-400">Your FitZone member account is ready.</p>
        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <x-auth.button type="submit">Log out</x-auth.button>
        </form>
    </section>
@endsection

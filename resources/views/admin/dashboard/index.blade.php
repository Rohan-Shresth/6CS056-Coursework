@extends('layouts.auth')

@section('title', 'Admin dashboard')

@section('content')
    <section class="w-full max-w-[430px] rounded-2xl border border-white/5 bg-ink px-5 py-7 shadow-2xl shadow-black/40 sm:px-6 sm:py-8">
        <x-auth.brand />
        <p class="mb-1 mt-6 text-xs font-bold uppercase tracking-wide text-brand">Administrator access</p>
        <h1 class="font-display text-[34px] font-extrabold uppercase leading-none tracking-tight">Welcome, {{ $user->name }}.</h1>
        <p class="mt-2 text-sm text-zinc-400">You are signed in to FitZone administration.</p>
        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <x-auth.button type="submit">Log out</x-auth.button>
        </form>
    </section>
@endsection

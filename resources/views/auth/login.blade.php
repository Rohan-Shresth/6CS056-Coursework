@extends('layouts.auth')

@section('title', 'Log in')

@section('content')
    <section class="w-full max-w-[430px] overflow-hidden rounded-2xl border border-white/5 bg-ink shadow-2xl shadow-black/40" aria-labelledby="login-heading">
        <div class="relative h-48 overflow-hidden sm:h-52">
            <img src="{{ asset('images/fitzone-auth-hero.jpg') }}" alt="Athlete lifting in a red-lit gym" class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/35 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-transparent to-black/15"></div>
            <div class="relative z-10 flex h-full items-start p-5 sm:p-6">
                <x-auth.brand />
            </div>
        </div>

        <div class="px-5 pb-7 pt-1 sm:px-6 sm:pb-8">
            <p class="mb-1 text-xs font-bold uppercase tracking-wide text-brand">Member and admin access</p>
            <h1 id="login-heading" class="font-display text-[34px] font-extrabold uppercase leading-none tracking-tight sm:text-[38px]">Welcome back.</h1>
            <p class="mt-2 text-sm text-zinc-400">Log in to book classes and log your training.</p>

            @if (session('status'))
                <p role="status" class="mt-4 rounded-lg border border-brand/40 bg-brand/10 px-3 py-2 text-xs text-rose-200">{{ session('status') }}</p>
            @endif
            <form data-auth-form="login" method="POST" action="{{ route('login.store') }}" novalidate class="mt-5 space-y-3.5">
                @csrf
                <x-auth.field name="email" label="Email" type="email" icon="mail" placeholder="name@example.com" autocomplete="email" />
                @error('email') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
                <x-auth.field name="password" label="Password" type="password" icon="lock" placeholder="Enter your password" autocomplete="current-password" toggleable />
                @error('password') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror

                <div class="flex items-center justify-between gap-3 pt-0.5 text-xs">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-zinc-200">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-[18px] rounded border-zinc-500 bg-control accent-brand focus:ring-brand">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="font-semibold text-brand transition hover:text-rose-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Forgot password?</a>
                </div>

                <x-auth.button type="submit" class="mt-1">Log in</x-auth.button>
            </form>

            <p class="mt-5 text-center text-xs text-zinc-400">
                New to FitZone?
                <a href="{{ route('register') }}" class="ml-1 font-semibold text-brand transition hover:text-rose-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Create an account</a>
            </p>
        </div>
    </section>
@endsection

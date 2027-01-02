@extends('layouts.auth')

@section('title', 'Create account')

@section('content')
    <section class="w-full max-w-[460px] overflow-hidden rounded-2xl border border-white/5 bg-ink shadow-2xl shadow-black/40" aria-labelledby="register-heading">
        <header class="flex h-14 items-center gap-3 border-b border-white/10 px-4 sm:px-5">
            <a href="{{ route('login') }}" aria-label="Back to log in" class="inline-flex size-9 items-center justify-center rounded-lg bg-white/[0.04] text-zinc-200 transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <span class="text-sm font-semibold">Create account</span>
        </header>

        <div class="max-h-[calc(100svh-6rem)] overflow-y-auto px-5 pb-6 pt-4 sm:px-6 sm:pb-7">
            <x-auth.brand />
            <p class="mb-1 mt-4 text-xs font-bold uppercase tracking-wide text-brand">Join FitZone</p>
            <h1 id="register-heading" class="font-display text-[34px] font-extrabold uppercase leading-[0.95] tracking-tight sm:text-[38px]">Create your<br class="hidden sm:block"> account</h1>
            <p class="mt-2 text-sm leading-5 text-zinc-400">Every new account is a member account. Choose a plan next.</p>

            <form data-auth-form="register" method="POST" action="{{ route('register.store') }}" novalidate class="mt-4 space-y-3">
                @csrf
                <x-auth.field name="name" label="Full name" icon="user" placeholder="Your full name" autocomplete="name" />
                @error('name') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
                <x-auth.field name="email" label="Email" type="email" icon="mail" placeholder="name@example.com" autocomplete="email" />
                @error('email') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
                <x-auth.field name="phone" label="Phone number" type="tel" icon="phone" placeholder="Your phone number" autocomplete="tel" />
                @error('phone') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
                <x-auth.field name="password" label="Password" type="password" icon="lock" placeholder="At least 8 characters" autocomplete="new-password" hint="Use 8 or more characters with a letter and a number." toggleable />
                @error('password') <p class="text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
                <x-auth.field name="password_confirmation" label="Confirm password" type="password" icon="lock" placeholder="Type it again" autocomplete="new-password" toggleable />

                <div class="pt-0.5">
                    <label class="inline-flex cursor-pointer items-start gap-2 text-xs leading-5 text-zinc-300">
                        <input type="checkbox" name="terms" value="1" data-terms @checked(old('terms')) class="mt-0.5 size-[18px] shrink-0 rounded border-zinc-500 bg-control accent-brand focus:ring-brand">
                        <span>I agree to the <a href="#terms" data-ui-only class="font-semibold text-brand hover:text-rose-300">Terms and Conditions</a>.</span>
                    </label>
                    <p data-terms-error class="hidden pl-[26px] text-[11px] font-medium text-rose-400" aria-live="polite">Please accept the Terms and Conditions to continue.</p>
                    @error('terms') <p class="pl-[26px] text-[11px] font-medium text-rose-400">{{ $message }}</p> @enderror
                </div>

                <x-auth.button type="submit" data-auth-submit disabled>Create account</x-auth.button>
                <p data-register-hint class="text-center text-[11px] text-zinc-400">Complete all required fields to continue.</p>
            </form>

            <p class="mt-4 text-center text-xs text-zinc-400">
                Already a member?
                <a href="{{ route('login') }}" class="ml-1 font-semibold text-brand transition hover:text-rose-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Log in</a>
            </p>
        </div>
    </section>
@endsection

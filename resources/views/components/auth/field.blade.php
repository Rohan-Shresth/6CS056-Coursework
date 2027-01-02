@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => '',
    'icon' => 'user',
    'autocomplete' => 'off',
    'hint' => null,
    'toggleable' => false,
])

@php
    $fieldId = 'auth-' . $name;
@endphp

<div data-field-wrapper="{{ $name }}" class="space-y-1.5">
    <label for="{{ $fieldId }}" class="block text-xs font-semibold text-zinc-100">{{ $label }}</label>
    <div class="relative flex h-11 items-center rounded-lg border border-zinc-500/80 bg-control transition focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/15 has-[[aria-invalid=true]]:border-brand">
        <span aria-hidden="true" class="pointer-events-none absolute left-3 flex size-4 items-center justify-center text-zinc-400">
            @if ($icon === 'mail')
                <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.7"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
            @elseif ($icon === 'phone')
                <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.7"><path d="M7 3h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M10 18h4"/></svg>
            @elseif ($icon === 'lock')
                <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.7"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
            @else
                <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
            @endif
        </span>
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name) }}"
            placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            data-auth-input
            aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
            aria-describedby="{{ $fieldId }}-hint {{ $fieldId }}-error"
            required
            class="h-full min-w-0 flex-1 rounded-lg bg-transparent py-2 pl-9 pr-3 text-sm text-white outline-none placeholder:text-zinc-400 focus-visible:ring-0 aria-[invalid=true]:text-rose-100 {{ $toggleable ? 'pr-11' : '' }}"
        >
        @if ($toggleable)
            <button type="button" data-password-toggle aria-label="Show {{ strtolower($label) }}" aria-pressed="false" class="absolute right-2.5 inline-flex size-7 items-center justify-center rounded-md text-zinc-400 transition hover:bg-white/5 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                <svg data-eye-open viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.7"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                <svg data-eye-closed viewBox="0 0 24 24" fill="none" class="hidden size-4" stroke="currentColor" stroke-width="1.7"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-3 3.5M6.2 6.2C3.9 7.7 2.5 12 2.5 12s3.5 6 9.5 6a9.5 9.5 0 0 0 3.2-.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
        @endif
    </div>
    @if ($hint)
        <p id="{{ $fieldId }}-hint" class="text-[11px] leading-4 text-zinc-400">{{ $hint }}</p>
    @endif
    <p id="{{ $fieldId }}-error" data-field-error class="hidden text-[11px] font-medium leading-4 text-rose-400" aria-live="polite"></p>
</div>

@props([
    'label' => null,
    'name' => '',
    'id' => null,
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'error' => null,
    'hint' => null,
    'icon' => null,
    'trailingIcon' => null,
])

@php
$inputId = $id ?? $name;
$hasError = $error || ($name && $errors->has($name));
$errorMessage = $error ?? ($name ? $errors->first($name) : null);
$inputClasses = 'w-full rounded-xl text-sm font-medium transition-all duration-200 border ' . 
    ($hasError 
        ? 'border-rose-400 dark:border-rose-600 bg-rose-50/40 dark:bg-rose-950/20 text-rose-900 dark:text-rose-200 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/20' 
        : 'border-slate-200/90 dark:border-white/10 bg-white/80 dark:bg-slate-900/80 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/20 focus:bg-white dark:focus:bg-slate-900 shadow-2xs') . 
    ' focus:outline-none disabled:bg-slate-100/60 disabled:text-slate-400 disabled:cursor-not-allowed dark:disabled:bg-slate-800/40' .
    ($icon ? ' pl-10' : ' pl-3.5') .
    ($trailingIcon ? ' pr-10' : ' pr-3.5') .
    ' py-2.5';
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $inputId }}" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-rose-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative rounded-lg">
        @if ($icon)
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                {!! $icon !!}
            </div>
        @endif

        <input 
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->except(['class', 'label', 'icon', 'trailingIcon', 'hint', 'error']) }}
            class="{{ $inputClasses }}"
        >

        @if ($trailingIcon)
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 dark:text-slate-500">
                {!! $trailingIcon !!}
            </div>
        @endif
    </div>

    @if ($hasError)
        <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400 flex items-center gap-1 font-medium">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            {{ $errorMessage }}
        </p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</p>
    @endif
</div>
@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'icon' => null,
])

@php
$baseClasses = 'inline-flex items-center justify-center font-semibold rounded-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer select-none active:scale-[0.97]';

$sizeClasses = match ($size) {
    'xs' => 'px-2.5 py-1 text-xs gap-1.5',
    'sm' => 'px-3.5 py-1.5 text-xs gap-2',
    'md' => 'px-4.5 py-2.5 text-sm gap-2',
    'lg' => 'px-5.5 py-3 text-base gap-2.5',
    default => 'px-4.5 py-2.5 text-sm gap-2',
};

$variantClasses = match ($variant) {
    'primary' => 'bg-gradient-to-r from-brand-600 via-indigo-600 to-violet-600 hover:from-brand-500 hover:via-indigo-500 hover:to-violet-500 text-white shadow-md shadow-brand-500/20 hover:shadow-lg hover:shadow-brand-500/30 focus:ring-brand-500 border border-transparent',
    'secondary' => 'bg-white/85 dark:bg-slate-800/85 hover:bg-slate-100 dark:hover:bg-slate-700/80 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-white/10 shadow-xs backdrop-blur-sm focus:ring-brand-500',
    'danger' => 'bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 text-white shadow-md shadow-rose-500/20 hover:shadow-lg hover:shadow-rose-500/30 focus:ring-rose-500 border border-transparent',
    'warning' => 'bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white shadow-md shadow-amber-500/20 focus:ring-amber-400 border border-transparent',
    'success' => 'bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white shadow-md shadow-emerald-500/20 hover:shadow-lg hover:shadow-emerald-500/30 focus:ring-emerald-500 border border-transparent',
    'outline' => 'border-2 border-brand-500 text-brand-600 hover:bg-brand-50 focus:ring-brand-500 dark:border-brand-400 dark:text-brand-400 dark:hover:bg-brand-950/40',
    'ghost' => 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 focus:ring-slate-400 dark:text-slate-400 dark:hover:text-white dark:hover:bg-white/5',
    default => 'bg-brand-600 hover:bg-brand-700 text-white shadow-sm focus:ring-brand-500',
};

$classes = "{$baseClasses} {$sizeClasses} {$variantClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <span class="shrink-0">{!! $icon !!}</span>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <span class="shrink-0">{!! $icon !!}</span>
        @endif
        {{ $slot }}
    </button>
@endif
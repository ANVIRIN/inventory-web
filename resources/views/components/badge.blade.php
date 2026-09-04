@props([
    'variant' => 'gray',
    'size' => 'sm',
    'dot' => false,
])

@php
$sizeClasses = match ($size) {
    'xs' => 'px-2 py-0.5 text-[10px] font-semibold gap-1',
    'sm' => 'px-2.5 py-0.5 text-xs font-medium gap-1.5',
    'md' => 'px-3 py-1 text-xs font-semibold gap-1.5',
    default => 'px-2.5 py-0.5 text-xs font-medium gap-1.5',
};

$variantClasses = match ($variant) {
    'brand' => 'bg-brand-50 text-brand-700 border border-brand-200 dark:bg-brand-950/50 dark:text-brand-300 dark:border-brand-800',
    'success' => 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800',
    'warning' => 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800',
    'danger' => 'bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800',
    'info' => 'bg-sky-50 text-sky-700 border border-sky-200 dark:bg-sky-950/50 dark:text-sky-300 dark:border-sky-800',
    'purple' => 'bg-purple-50 text-purple-700 border border-purple-200 dark:bg-purple-950/50 dark:text-purple-300 dark:border-purple-800',
    default => 'bg-slate-100 text-slate-700 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
};

$dotClasses = match ($variant) {
    'brand' => 'bg-brand-500',
    'success' => 'bg-emerald-500',
    'warning' => 'bg-amber-500',
    'danger' => 'bg-rose-500',
    'info' => 'bg-sky-500',
    'purple' => 'bg-purple-500',
    default => 'bg-slate-400',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full {$sizeClasses} {$variantClasses} whitespace-nowrap"]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotClasses }} shrink-0"></span>
    @endif
    {{ $slot }}
</span>
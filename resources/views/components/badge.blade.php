@props([
    'variant' => 'gray',
    'size' => 'sm',
    'dot' => false,
    'pulse' => false,
])

@php
$sizeClasses = match ($size) {
    'xs' => 'px-2.5 py-0.5 text-[10px] font-bold gap-1.5',
    'sm' => 'px-3 py-1 text-xs font-semibold gap-1.5',
    'md' => 'px-3.5 py-1.5 text-xs font-bold gap-2',
    default => 'px-3 py-1 text-xs font-semibold gap-1.5',
};

$variantClasses = match ($variant) {
    'brand' => 'bg-brand-500/10 text-brand-700 border border-brand-500/25 dark:bg-brand-500/15 dark:text-brand-300 dark:border-brand-500/35',
    'success' => 'bg-emerald-500/10 text-emerald-700 border border-emerald-500/25 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/35',
    'warning' => 'bg-amber-500/10 text-amber-700 border border-amber-500/25 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/35',
    'danger' => 'bg-rose-500/10 text-rose-700 border border-rose-500/25 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/35',
    'info' => 'bg-sky-500/10 text-sky-700 border border-sky-500/25 dark:bg-sky-500/15 dark:text-sky-300 dark:border-sky-500/35',
    'purple' => 'bg-purple-500/10 text-purple-700 border border-purple-500/25 dark:bg-purple-500/15 dark:text-purple-300 dark:border-purple-500/35',
    default => 'bg-slate-500/10 text-slate-700 border border-slate-500/20 dark:bg-slate-500/15 dark:text-slate-300 dark:border-slate-500/30',
};

$dotClasses = match ($variant) {
    'brand' => 'bg-brand-500 shadow-glow-brand',
    'success' => 'bg-emerald-500 shadow-glow-emerald',
    'warning' => 'bg-amber-500 shadow-glow-amber',
    'danger' => 'bg-rose-500 shadow-glow-rose',
    'info' => 'bg-sky-500 shadow-sky-500/50',
    'purple' => 'bg-purple-500 shadow-purple-500/50',
    default => 'bg-slate-400',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full {$sizeClasses} {$variantClasses} backdrop-blur-xs whitespace-nowrap shadow-2xs"]) }}>
    @if ($dot)
        <span class="relative flex h-1.5 w-1.5 shrink-0">
            @if ($pulse)
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $dotClasses }} opacity-75"></span>
            @endif
            <span class="relative inline-flex rounded-full h-1.5 w-1.5 {{ $dotClasses }}"></span>
        </span>
    @endif
    {{ $slot }}
</span>
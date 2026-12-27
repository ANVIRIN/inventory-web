@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => null,
    'color' => 'brand',
    'badge' => null,
    'badgeType' => 'success',
])

@php
$colorStyles = match ($color) {
    'brand' => [
        'bg' => 'bg-brand-500/10 dark:bg-brand-500/15',
        'text' => 'text-brand-600 dark:text-brand-400',
        'border' => 'border-brand-500/20 dark:border-brand-500/30',
        'glow' => 'bg-brand-500',
        'shadow' => 'shadow-glow-brand',
    ],
    'emerald' => [
        'bg' => 'bg-emerald-500/10 dark:bg-emerald-500/15',
        'text' => 'text-emerald-600 dark:text-emerald-400',
        'border' => 'border-emerald-500/20 dark:border-emerald-500/30',
        'glow' => 'bg-emerald-500',
        'shadow' => 'shadow-glow-emerald',
    ],
    'amber' => [
        'bg' => 'bg-amber-500/10 dark:bg-amber-500/15',
        'text' => 'text-amber-600 dark:text-amber-400',
        'border' => 'border-amber-500/20 dark:border-amber-500/30',
        'glow' => 'bg-amber-500',
        'shadow' => 'shadow-glow-amber',
    ],
    'rose' => [
        'bg' => 'bg-rose-500/10 dark:bg-rose-500/15',
        'text' => 'text-rose-600 dark:text-rose-400',
        'border' => 'border-rose-500/20 dark:border-rose-500/30',
        'glow' => 'bg-rose-500',
        'shadow' => 'shadow-glow-rose',
    ],
    'purple' => [
        'bg' => 'bg-purple-500/10 dark:bg-purple-500/15',
        'text' => 'text-purple-600 dark:text-purple-400',
        'border' => 'border-purple-500/20 dark:border-purple-500/30',
        'glow' => 'bg-purple-500',
        'shadow' => 'shadow-purple-500/20',
    ],
    default => [
        'bg' => 'bg-slate-500/10 dark:bg-slate-500/15',
        'text' => 'text-slate-600 dark:text-slate-300',
        'border' => 'border-slate-500/20 dark:border-slate-500/30',
        'glow' => 'bg-slate-400',
        'shadow' => 'shadow-slate-500/10',
    ],
};
@endphp

<div {{ $attributes->merge(['class' => 'bento-card group glass-card rounded-2xl sm:rounded-3xl p-5 sm:p-6 shadow-bento dark:shadow-bento-dark hover:shadow-enterprise border border-slate-200/80 dark:border-white/10 relative overflow-hidden transition-all duration-300']) }}>
    <!-- Ambient Corner Glow Spot -->
    <div class="pointer-events-none absolute -right-6 -bottom-6 w-24 h-24 rounded-full blur-2xl opacity-15 transition-opacity duration-300 group-hover:opacity-40 {{ $colorStyles['glow'] }}"></div>

    <div class="flex items-start justify-between gap-4 relative z-10">
        <div class="flex-1 min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full {{ $colorStyles['glow'] }} shrink-0"></span>
                {{ $title }}
            </p>
            <div class="mt-2.5 flex items-baseline gap-2 flex-wrap">
                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white tabular-nums">
                    {{ $value }}
                </span>
                @if ($badge)
                    <x-badge :variant="$badgeType" size="xs" :dot="true">
                        {{ $badge }}
                    </x-badge>
                @endif
            </div>
            @if ($subtitle)
                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 font-medium truncate">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if ($icon)
            <div class="p-3 rounded-2xl {{ $colorStyles['bg'] }} {{ $colorStyles['text'] }} {{ $colorStyles['border'] }} border shrink-0 transition-all duration-300 group-hover:scale-110 group-hover:rotate-3 shadow-xs">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>
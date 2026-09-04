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
        'bg' => 'bg-brand-50 dark:bg-brand-950/40',
        'text' => 'text-brand-600 dark:text-brand-400',
        'border' => 'border-brand-100 dark:border-brand-900/30',
        'glow' => 'group-hover:border-brand-300 dark:group-hover:border-brand-700',
    ],
    'emerald' => [
        'bg' => 'bg-emerald-50 dark:bg-emerald-950/40',
        'text' => 'text-emerald-600 dark:text-emerald-400',
        'border' => 'border-emerald-100 dark:border-emerald-900/30',
        'glow' => 'group-hover:border-emerald-300 dark:group-hover:border-emerald-700',
    ],
    'amber' => [
        'bg' => 'bg-amber-50 dark:bg-amber-950/40',
        'text' => 'text-amber-600 dark:text-amber-400',
        'border' => 'border-amber-100 dark:border-amber-900/30',
        'glow' => 'group-hover:border-amber-300 dark:group-hover:border-amber-700',
    ],
    'rose' => [
        'bg' => 'bg-rose-50 dark:bg-rose-950/40',
        'text' => 'text-rose-600 dark:text-rose-400',
        'border' => 'border-rose-100 dark:border-rose-900/30',
        'glow' => 'group-hover:border-rose-300 dark:group-hover:border-rose-700',
    ],
    'purple' => [
        'bg' => 'bg-purple-50 dark:bg-purple-950/40',
        'text' => 'text-purple-600 dark:text-purple-400',
        'border' => 'border-purple-100 dark:border-purple-900/30',
        'glow' => 'group-hover:border-purple-300 dark:group-hover:border-purple-700',
    ],
    default => [
        'bg' => 'bg-slate-100 dark:bg-slate-800',
        'text' => 'text-slate-600 dark:text-slate-300',
        'border' => 'border-slate-200 dark:border-slate-700',
        'glow' => 'group-hover:border-slate-300 dark:group-hover:border-slate-600',
    ],
};
@endphp

<div {{ $attributes->merge(['class' => 'group relative bg-white dark:bg-slate-900 rounded-xl p-5 border border-slate-200 dark:border-slate-800 shadow-subtle hover:shadow-enterprise transition-all duration-200 overflow-hidden']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">
                {{ $title }}
            </p>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
                    {{ $value }}
                </span>
                @if ($badge)
                    <x-badge :variant="$badgeType" size="xs">
                        {{ $badge }}
                    </x-badge>
                @endif
            </div>
            @if ($subtitle)
                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if ($icon)
            <div class="p-3 rounded-xl {{ $colorStyles['bg'] }} {{ $colorStyles['text'] }} {{ $colorStyles['border'] }} border shrink-0 transition-transform duration-200 group-hover:scale-105">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>
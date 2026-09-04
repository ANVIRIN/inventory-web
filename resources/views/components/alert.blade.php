@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => true,
])

@php
$styles = match ($type) {
    'success' => [
        'bg' => 'bg-emerald-50 dark:bg-emerald-950/30',
        'border' => 'border-emerald-200 dark:border-emerald-800/60',
        'text' => 'text-emerald-800 dark:text-emerald-200',
        'icon' => '<svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    ],
    'error' => [
        'bg' => 'bg-rose-50 dark:bg-rose-950/30',
        'border' => 'border-rose-200 dark:border-rose-800/60',
        'text' => 'text-rose-800 dark:text-rose-200',
        'icon' => '<svg class="w-5 h-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    ],
    'warning' => [
        'bg' => 'bg-amber-50 dark:bg-amber-950/30',
        'border' => 'border-amber-200 dark:border-amber-800/60',
        'text' => 'text-amber-800 dark:text-amber-200',
        'icon' => '<svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
    ],
    default => [
        'bg' => 'bg-sky-50 dark:bg-sky-950/30',
        'border' => 'border-sky-200 dark:border-sky-800/60',
        'text' => 'text-sky-800 dark:text-sky-200',
        'icon' => '<svg class="w-5 h-5 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    ],
};
@endphp

<div 
    x-data="{ show: true }"
    x-show="show"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="p-4 rounded-xl border {{ $styles['bg'] }} {{ $styles['border'] }} {{ $styles['text'] }} flex items-start gap-3 shadow-subtle my-3"
>
    <div class="shrink-0 mt-0.5">
        {!! $styles['icon'] !!}
    </div>

    <div class="flex-1 text-sm">
        @if ($title)
            <h4 class="font-semibold mb-0.5">{{ $title }}</h4>
        @endif
        <div>{{ $slot }}</div>
    </div>

    @if ($dismissible)
        <button 
            type="button" 
            x-on:click="show = false" 
            class="shrink-0 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-lg transition-colors"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
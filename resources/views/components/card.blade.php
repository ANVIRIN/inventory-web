@props([
    'title' => null,
    'subtitle' => null,
    'noPadding' => false,
])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800/80 shadow-subtle overflow-hidden transition-all duration-200']) }}>
    @if ($title || isset($headerAction))
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                @if ($title)
                    <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100 tracking-tight">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>

            @if (isset($headerAction))
                <div class="flex items-center gap-2">
                    {{ $headerAction }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $noPadding ? '' : 'p-5 sm:p-6' }}">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-5 py-3.5 bg-slate-50/50 dark:bg-slate-900/40 border-t border-slate-100 dark:border-slate-800">
            {{ $footer }}
        </div>
    @endif
</div>
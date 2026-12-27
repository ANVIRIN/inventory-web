@props([
    'title' => null,
    'subtitle' => null,
    'noPadding' => false,
])

<div {{ $attributes->merge(['class' => 'glass-card rounded-2xl sm:rounded-3xl shadow-bento dark:shadow-bento-dark overflow-hidden transition-all duration-300 hover:shadow-enterprise']) }}>
    @if ($title || isset($headerAction))
        <div class="px-6 py-4.5 border-b border-slate-100/90 dark:border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 bg-slate-50/40 dark:bg-white/[0.02]">
            <div>
                @if ($title)
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                        {{ $title }}
                    </h3>
                @endif
                @if ($subtitle)
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">{{ $subtitle }}</p>
                @endif
            </div>

            @if (isset($headerAction))
                <div class="flex items-center gap-2">
                    {{ $headerAction }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $noPadding ? '' : 'p-6 sm:p-7' }}">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-6 py-4 bg-slate-50/70 dark:bg-white/[0.02] border-t border-slate-100/90 dark:border-white/5">
            {{ $footer }}
        </div>
    @endif
</div>
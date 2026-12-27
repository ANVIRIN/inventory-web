@props([
    'headers' => [],
    'empty' => false,
    'emptyMessage' => 'Tidak ada data yang ditemukan.',
])

<div class="w-full overflow-x-auto rounded-2xl border border-slate-200/90 dark:border-white/10 shadow-2xs">
    <table {{ $attributes->merge(['class' => 'w-full text-left text-sm text-slate-600 dark:text-slate-300 divide-y divide-slate-100 dark:divide-white/5']) }}>
        @if (!empty($headers))
            <thead class="bg-slate-50/80 dark:bg-white/[0.02] text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif

        <tbody class="divide-y divide-slate-100 dark:divide-white/5 bg-white/90 dark:bg-slate-900/90">
            @if ($empty)
                <tr>
                    <td colspan="{{ count($headers) ?: 1 }}" class="px-6 py-12 text-center text-slate-400 dark:text-slate-500">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="p-3 bg-slate-100 dark:bg-slate-800 rounded-full text-slate-400">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium">{{ $emptyMessage }}</span>
                        </div>
                    </td>
                </tr>
            @else
                {{ $slot }}
            @endif
        </tbody>
    </table>
</div>
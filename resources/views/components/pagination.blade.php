@props([
    'paginator',
    'label' => 'data',
])

@if($paginator->total() > 0)
    <div class="flex flex-col gap-3 border-t border-[#E2EBF3] px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-slate-500">
            Menampilkan <span class="font-tabular font-medium text-slate-700">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            dari <span class="font-tabular font-medium text-slate-700">{{ number_format($paginator->total(), 0, ',', '.') }}</span> {{ $label }}
        </p>

        @if($paginator->hasPages())
            <nav class="flex items-center gap-1.5" aria-label="Pagination">
                @if($paginator->onFirstPage())
                    <span class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-400">
                        &lsaquo; Sebelumnya
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                        &lsaquo; Sebelumnya
                    </a>
                @endif

                @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                    @if($page === $paginator->currentPage())
                        <span class="font-tabular inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#0A1931] text-xs font-semibold text-white">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" class="font-tabular inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                @if($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                        Berikutnya &rsaquo;
                    </a>
                @else
                    <span class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-400">
                        Berikutnya &rsaquo;
                    </span>
                @endif
            </nav>
        @endif
    </div>
@endif

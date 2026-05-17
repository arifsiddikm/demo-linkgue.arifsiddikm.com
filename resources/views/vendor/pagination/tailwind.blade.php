@if ($paginator->hasPages())
<div style="display:flex;align-items:center;justify-content:space-between;font-size:.85rem;">
    <div style="color:#64748b;">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </div>
    <div style="display:flex;gap:.35rem;">
        @if ($paginator->onFirstPage())
            <span style="padding:.4rem .75rem;border-radius:8px;background:#f1f5f9;color:#cbd5e1;cursor:default;">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="padding:.4rem .75rem;border-radius:8px;background:#eff6ff;color:#2563eb;text-decoration:none;border:1px solid #bfdbfe;">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="padding:.4rem .75rem;border-radius:8px;color:#94a3b8;">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="padding:.4rem .75rem;border-radius:8px;background:#3b82f6;color:#fff;font-weight:700;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:.4rem .75rem;border-radius:8px;background:#eff6ff;color:#2563eb;text-decoration:none;border:1px solid #bfdbfe;">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="padding:.4rem .75rem;border-radius:8px;background:#eff6ff;color:#2563eb;text-decoration:none;border:1px solid #bfdbfe;">›</a>
        @else
            <span style="padding:.4rem .75rem;border-radius:8px;background:#f1f5f9;color:#cbd5e1;cursor:default;">›</span>
        @endif
    </div>
</div>
@endif

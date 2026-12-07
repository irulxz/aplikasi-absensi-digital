@if ($paginator->hasPages())
    @once
        <style>
            .app-pagination {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
                width: 100%;
                font-size: 13px;
            }

            .app-pagination-info {
                margin: 0;
                color: #64748b;
                font-size: 13px;
            }

            .app-pagination-info strong {
                color: #17243b;
                font-weight: 650;
            }

            .app-pagination-list {
                display: inline-flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 6px;
                list-style: none;
                margin: 0;
                padding: 0;
            }

            .app-pagination-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 34px;
                height: 34px;
                padding: 0 10px;
                border-radius: 8px;
                border: 1px solid #d9e1ec;
                background: #ffffff;
                color: #334155;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            }

            a.app-pagination-link:hover {
                background: #f5f7fb;
                border-color: #cbd5e1;
                color: #17243b;
            }

            .app-pagination-link.is-active {
                background: #4f46e5;
                border-color: #4f46e5;
                color: #ffffff;
                cursor: default;
            }

            .app-pagination-link.is-disabled {
                background: #f8fafc;
                border-color: #e8edf4;
                color: #94a3b8;
                cursor: not-allowed;
            }

            .app-pagination-dots {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 28px;
                height: 34px;
                color: #64748b;
                font-weight: 600;
            }

            .app-pagination-link svg {
                width: 16px;
                height: 16px;
                display: block;
                flex-shrink: 0;
            }
        </style>
    @endonce

    <nav class="app-pagination" role="navigation" aria-label="Navigasi halaman">
        <p class="app-pagination-info">
            Menampilkan
            <strong>{{ $paginator->firstItem() }}</strong>
            &ndash;
            <strong>{{ $paginator->lastItem() }}</strong>
            dari
            <strong>{{ $paginator->total() }}</strong>
            data
        </p>

        <ul class="app-pagination-list">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span class="app-pagination-link is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </li>
            @else
                <li>
                    <a class="app-pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </li>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="app-pagination-dots" aria-disabled="true">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="app-pagination-link is-active" aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a class="app-pagination-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a class="app-pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </li>
            @else
                <li>
                    <span class="app-pagination-link is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif

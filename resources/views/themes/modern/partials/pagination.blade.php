@if ($paginator->hasPages())
    <nav class="flex items-center justify-center gap-2">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-gray-500 cursor-not-allowed">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-gray-300 hover:bg-white/10 transition-colors">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </a>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="w-10 h-10 rounded-lg flex items-center justify-center text-gray-500">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="w-10 h-10 rounded-lg bg-gradient-to-r from-accent-500 to-primary-500 flex items-center justify-center text-white font-semibold">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-gray-300 hover:bg-white/10 transition-colors">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-gray-300 hover:bg-white/10 transition-colors">
                <ion-icon name="chevron-forward-outline"></ion-icon>
            </a>
        @else
            <span class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-gray-500 cursor-not-allowed">
                <ion-icon name="chevron-forward-outline"></ion-icon>
            </span>
        @endif
    </nav>
@endif


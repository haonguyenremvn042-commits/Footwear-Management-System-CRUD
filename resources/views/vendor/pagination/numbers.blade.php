@if ($paginator->hasPages())
    <nav class="flex justify-center mt-4">
        <ul class="flex items-center space-x-2">

            @foreach ($elements as $element)

                {{-- Dấu ... --}}
                @if (is_string($element))
                    <li>
                        <span class="px-3 py-1 text-gray-500">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                {{-- Các số trang --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow transition duration-200">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" 
                                   class="px-4 py-2 bg-white border rounded-lg shadow hover:bg-blue-500 hover:text-white transition duration-200">
                                    {{ $page }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif

            @endforeach

        </ul>
    </nav>
@endif

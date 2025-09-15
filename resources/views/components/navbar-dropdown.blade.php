@props(['menu'])

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle {{ collect($menu['sections'])->flatMap(fn($s) => collect($s['items'])->pluck('route'))->contains(function ($route) {
            return request()->is(ltrim($route, '/'));
        })
        ? 'active'
        : '' }}"
        href="#" id="navbarDropdown-{{ Str::slug($menu['title']) }}" role="button" data-bs-toggle="dropdown"
        aria-expanded="false">
        {{ $menu['title'] }}
    </a>

    <ul class="dropdown-menu" aria-labelledby="navbarDropdown-{{ Str::slug($menu['title']) }}">
        @foreach ($menu['sections'] as $section)
            @if (!empty($section['header']))
                <li>
                    <h6 class="dropdown-header">{{ $section['header'] }}</h6>
                </li>
            @endif

            @foreach ($section['items'] as $item)
                @php
                    $isActive = request()->is(ltrim($item['route'], '/'));
                @endphp
                <li>
                    <a class="dropdown-item d-flex align-items-center {{ $isActive ? 'active' : '' }}"
                        href="{{ url($item['route']) }}">
                        {{-- Optional icon --}}
                        @if (isset($item['icon']))
                            <i class="{{ $item['icon'] }} me-2"></i>
                        @endif

                        <span>{{ $item['title'] }}</span>

                        {{-- Optional badge --}}
                        @if (isset($item['badge']))
                            <span class="badge bg-primary ms-2">{{ $item['badge'] }}</span>
                        @endif
                    </a>

                    {{-- Optional description --}}
                    @if (isset($item['desc']))
                        <small class="dropdown-item-text text-muted ms-4">{{ $item['desc'] }}</small>
                    @endif
                </li>
            @endforeach

            <li>
                <hr class="dropdown-divider">
            </li>
        @endforeach
    </ul>
</li>

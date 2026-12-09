<nav class="tf-nav">
    <ul class="tf-nav__list">
        @foreach ($items as $item)
            @php
                $hasChildren = !empty($item['children']);
                $isActive = request()->routeIs(...(array) ($item['active'] ?? ($item['route'] ?? '')));
            @endphp
            <li class="tf-nav__item {{ $hasChildren ? 'has-children' : '' }}"
                @if ($hasChildren) x-data="{ open: {{ $isActive ? 'true' : 'false' }} }" @endif>
                @if ($hasChildren)
                    <button type = "button" class="tf-nav__link tf-nav__toggle {{ $isActive ? 'is-active' : '' }}"
                        @click="open = !open" :aria-expanded="open.toString()">
                        @if (!empty($item['icon']))
                            <i class="{{ $item['icon'] }}"></i>
                        @endif
                        <span>{{ __($item['title']) }}</span>
                        <i class="fa-solid fa-chevron-down tf-nav__chevron" :class="{ 'is-open': open }"></i>
                    </button>
                    <ul class="tf-nav__children" x-show="open" x-transition>
                        @foreach ($item['children'] as $child)
                            <li>
                                <a href="{{ route($child['route']) }}" @class([
                                    'tf-nav__link',
                                    'is-active' => request()->routeIs(
                                        ...(array) ($child['active'] ?? $child['route'])),
                                ])>
                                    <span>{{ __($child['title']) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <a href="{{ route($item['route']) }}" @class(['tf-nav__link', 'is-active' => $isActive])>
                        @if (!empty($item['icon']))
                            <i class="{{ $item['icon'] }}"></i>
                        @endif
                        <span>{{ __($item['title']) }}</span>
                    </a>
                @endif
            </li>
        @endforeach
    </ul>
</nav>

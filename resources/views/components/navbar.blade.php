@php
    $current = request()->route()?->getName();

    $links = [
        ['label' => 'Home', 'route' => 'home', 'active' => ['home']],
        ['label' => 'About', 'route' => 'about', 'active' => ['about']],
        ['label' => 'Services', 'route' => 'services.index', 'active' => ['services.*']],
        ['label' => 'Projects', 'route' => 'projects.index', 'active' => ['projects.*']],
        ['label' => 'How It Works', 'route' => 'how-it-works', 'active' => ['how-it-works']],
        ['label' => 'Service Areas', 'route' => 'service-areas', 'active' => ['service-areas']],
        ['label' => 'Contact', 'route' => 'contact', 'active' => ['contact', 'contact.store']],
    ];

    $isActive = fn (array $patterns) => $current && collect($patterns)->contains(fn ($p) => \Illuminate\Support\Str::is($p, $current));
@endphp

<div class="hidden border-b border-line bg-cream/70 lg:block">
    <div class="container-site flex h-10 items-center justify-between text-xs">
        <p class="flex items-center gap-6">
            <a href="tel:+15550148200" class="inline-flex items-center gap-2 font-medium text-ink-soft transition hover:text-ink">
                <x-icon name="phone" class="h-3.5 w-3.5 text-sage-deep" />
                +1 (555) 014-8200
            </a>
            <a href="mailto:hello@homefix.care" class="inline-flex items-center gap-2 font-medium text-ink-soft transition hover:text-ink">
                <x-icon name="mail" class="h-3.5 w-3.5 text-sage-deep" />
                hello@homefix.care
            </a>
        </p>
        <p class="flex items-center gap-6 text-ink-soft">
            <span class="inline-flex items-center gap-2">
                <x-icon name="clock" class="h-3.5 w-3.5 text-sage-deep" />
                Mon – Sat, 08:00 – 18:00
            </span>
            <a href="{{ route('service-areas') }}" class="inline-flex items-center gap-2 font-medium transition hover:text-ink">
                <x-icon name="map-pin" class="h-3.5 w-3.5 text-sage-deep" />
                Serving homes citywide
            </a>
        </p>
    </div>
</div>

<header x-data="{ open: false }"
        @keydown.escape.window="open = false"
        class="sticky top-0 z-50 border-b border-line bg-paper/95 backdrop-blur-sm">
    <nav class="container-site flex h-[4.5rem] items-center justify-between gap-6" aria-label="Main navigation">
        <x-brand-logo />

        <ul class="hidden items-center gap-8 xl:flex">
            @foreach ($links as $link)
                <li>
                    <a href="{{ route($link['route']) }}"
                       @class(['nav-link', 'nav-link-active' => $isActive($link['active'])])
                       @if ($isActive($link['active'])) aria-current="page" @endif>
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="hidden xl:block">
            <a href="{{ route('service-request.create') }}" class="btn btn-primary btn-md">
                Request a Service
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <button type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-line bg-white text-ink transition hover:border-sage-deep xl:hidden"
                @click="open = !open"
                :aria-expanded="open ? 'true' : 'false'"
                aria-controls="mobile-nav"
                aria-label="Toggle menu">
            <x-icon name="menu" class="h-5 w-5" x-show="!open" x-cloak />
            <x-icon name="cross" class="h-5 w-5" x-show="open" x-cloak />
        </button>
    </nav>

    <div id="mobile-nav"
         class="border-t border-line bg-paper xl:hidden"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1">
        <div class="container-site py-4">
            <ul class="divide-y divide-line border-y border-line text-[0.95rem]">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ route($link['route']) }}"
                           @click="open = false"
                           @class([
                               'flex items-center justify-between py-3.5 font-medium transition',
                               $isActive($link['active']) ? 'text-sage-deep' : 'text-ink hover:text-sage-deep',
                           ])
                           @if ($isActive($link['active'])) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-5 grid gap-3">
                <a href="{{ route('service-request.create') }}" @click="open = false" class="btn btn-primary btn-lg w-full">
                    Request a Service
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
                <a href="tel:+15550148200" class="inline-flex items-center justify-center gap-2 text-sm font-medium text-ink-soft">
                    <x-icon name="phone" class="h-4 w-4 text-sage-deep" />
                    +1 (555) 014-8200
                </a>
            </div>
        </div>
    </div>
</header>
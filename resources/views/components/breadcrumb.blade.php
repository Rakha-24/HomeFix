@props(['items' => []])

@if (count($items) > 1)
<nav aria-label="Breadcrumb" class="container-site pt-6 sm:pt-8">
    <ol class="flex flex-wrap items-center gap-2 text-sm">
        <li>
            <a href="{{ route('home') }}" class="text-ink-soft transition hover:text-sage-deep">Home</a>
        </li>
        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                <span class="text-ink/30" aria-hidden="true">/</span>
                @if (! empty($item['url']) && ! ($item['current'] ?? false))
                    <a href="{{ $item['url'] }}" class="text-ink-soft transition hover:text-sage-deep">{{ $item['label'] }}</a>
                @else
                    <span @if ($item['current'] ?? false) aria-current="page" @endif class="font-medium text-ink">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
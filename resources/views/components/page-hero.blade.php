@props([
    'eyebrow' => null,
    'title' => null,
    'lead' => null,
    'tone' => 'paper',
    'className' => '',
    'withBreadcrumb' => false,
    'breadcrumb' => [],
])

@php
    $tones = [
        'paper' => 'bg-paper',
        'cream' => 'bg-cream/60',
        'sage' => 'band-dark',
    ];
@endphp

<section @class(['border-b border-line', $tones[$tone] ?? 'bg-paper', $className])>
    @if ($withBreadcrumb && $tone === 'paper')
        <x-breadcrumb :items="(array) ($breadcrumb ?? [])" />
    @endif

    <div class="container-site py-14 sm:py-16 lg:py-20">
        <div class="max-w-3xl">
            @if ($eyebrow)
                <p @class(['kicker', $tone === 'sage' ? 'text-white/60' : ''])>{{ $eyebrow }}</p>
            @endif

            @if ($title)
                <h1 @class(['page-title mt-4', $tone === 'sage' ? 'text-white' : ''])>{{ $title }}</h1>
            @endif

            @if ($lead)
                <p @class(['lede mt-5', $tone === 'sage' ? 'text-white/70' : ''])>{{ $lead }}</p>
            @endif

            {{ $slot }}
        </div>
    </div>
</section>
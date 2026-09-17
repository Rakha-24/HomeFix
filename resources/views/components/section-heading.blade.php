@props([
    'eyebrow' => null,
    'title' => null,
    'lead' => null,
    'align' => 'left',
    'layout' => 'stack',
    'className' => '',
])

@if ($layout === 'split')
    <div @class(['grid gap-6 lg:grid-cols-12 lg:items-end', $className])>
        <div class="max-w-2xl lg:col-span-6">
            @if ($eyebrow)
                <p class="kicker">{{ $eyebrow }}</p>
            @endif
            @if ($title)
                <h2 class="display-title-md mt-3">{{ $title }}</h2>
            @endif
        </div>
        @if ($lead)
            <p class="lede max-w-xl lg:col-span-6 lg:ml-auto">{{ $lead }}</p>
        @endif
    </div>
@else
    <div @class([
        'max-w-2xl',
        $align === 'center' ? 'mx-auto text-center' : '',
        $className,
    ])>
        @if ($eyebrow)
            <p class="kicker">{{ $eyebrow }}</p>
        @endif
        @if ($title)
            <h2 class="display-title-md mt-3">{{ $title }}</h2>
        @endif
        @if ($lead)
            <p class="lede mt-4">{{ $lead }}</p>
        @endif
    </div>
@endif
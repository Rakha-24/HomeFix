@props(['steps' => [], 'className' => ''])

<ol @class(['grid gap-10 md:grid-cols-3 md:gap-0 md:divide-x md:divide-white/12', $className])>
    @foreach ($steps as $index => $step)
        <li class="relative md:px-8 md:first:pl-0 md:last:pr-0">
            <span class="font-display text-5xl font-semibold leading-none text-white/15" aria-hidden="true">
                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
            </span>
            @if (! empty($step['title']))
                <h3 class="mt-4 font-display text-xl font-semibold tracking-tight text-white">{{ $step['title'] }}</h3>
            @endif
            <p class="mt-2.5 text-sm leading-relaxed text-white/70">{{ $step['text'] }}</p>
        </li>
    @endforeach
</ol>
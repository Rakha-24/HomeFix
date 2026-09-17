@props(['suffix' => true, 'dark' => false])

<a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5" aria-label="HomeFix — home">
    <span @class([
        'grid h-9 w-9 place-items-center rounded-lg transition',
        'bg-sage-deep group-hover:bg-sage-dark' => ! $dark,
        'bg-white/12 ring-1 ring-white/20 group-hover:bg-white/20' => $dark,
    ])>
        <svg viewBox="0 0 32 32" class="h-5 w-5" aria-hidden="true">
            <path d="M16 6.8 6.2 13.9h2.3v9.6h14.9v-9.6h2.3L16 6.8Z" fill="{{ $dark ? '#faf7f0' : '#faf7f0' }}"/>
            <rect x="13.4" y="16.6" width="5.2" height="6.4" rx="1.3" fill="#c56a44"/>
        </svg>
    </span>
    <span @class(['font-display text-[1.35rem] font-semibold tracking-tight', $dark ? 'text-white' : 'text-ink'])>
        Home<span @class($dark ? 'text-sage-light' : 'text-sage-deep')>Fix</span>@if ($suffix)<span class="text-terra">.</span>@endif
    </span>
</a>
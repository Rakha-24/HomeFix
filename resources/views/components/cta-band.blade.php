@props([
    'eyebrow' => 'Ready when you are',
    'title' => null,
    'lead' => null,
    'primaryLabel' => 'Request a Service',
    'primaryRoute' => 'service-request.create',
    'secondaryLabel' => 'Contact us',
    'secondaryRoute' => 'contact',
    'className' => '',
    'primary' => 'btn-white',
])

<section @class(['band-dark border-t border-sage-dark', $className])>
    <div class="container-site grid gap-8 py-16 sm:py-20 lg:grid-cols-12 lg:items-center lg:gap-12 lg:py-24">
        <div class="lg:col-span-7">
            @if ($eyebrow)
                <p class="kicker text-white/60">{{ $eyebrow }}</p>
            @endif
            @if ($title)
                <h2 class="display-title-md mt-3 text-white">{{ $title }}</h2>
            @endif
            @if ($lead)
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/70 sm:text-lg">{{ $lead }}</p>
            @endif
        </div>

        <div class="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:justify-end">
            <a href="{{ route($primaryRoute) }}" @class(['btn btn-lg', $primary])>
                {{ $primaryLabel }}
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
            <a href="{{ route($secondaryRoute) }}" class="btn btn-dark-outline btn-lg">
                {{ $secondaryLabel }}
            </a>
        </div>
    </div>
</section>
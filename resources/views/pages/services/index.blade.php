<x-layout
    title="Home Services — Cleaning, Repairs & Maintenance"
    metaDescription="Explore HomeFix services: regular and deep cleaning, move-in/out cleaning, AC maintenance, plumbing and electrical repair, furniture assembly, pest control, garden care, and more."
>
    <x-page-hero
        eyebrow="Our services"
        title="Practical home care, one trusted team"
        lead="Ten services covering cleaning, repairs, maintenance, and outdoor care — each delivered by a dedicated team, with clear scopes and honest guidance."
    />

    {{-- CATEGORY JUMP --}}
    <div class="border-b border-line bg-cream/40">
        <div class="container-site flex flex-wrap items-center gap-x-8 gap-y-2 py-4 text-sm">
            <span class="kicker">Jump to</span>
            @foreach ($categories as $category)
                <a href="#{{ $category['key'] }}" class="font-medium text-ink-soft transition hover:text-sage-deep">
                    {{ $category['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <section class="section">
        <div class="container-site space-y-20 sm:space-y-28">
            @foreach ($categories as $category)
                <div id="{{ $category['key'] }}" class="scroll-mt-24">
                    <div class="flex items-baseline justify-between gap-6 border-t-2 border-sage-deep pt-6">
                        <div>
                            <p class="kicker">Category 0{{ $loop->iteration }}</p>
                            <h2 class="display-title-md mt-2">{{ $category['label'] }}</h2>
                        </div>
                        <p class="shrink-0 text-sm text-ink-soft">
                            {{ $category['services']->count() }} service{{ $category['services']->count() === 1 ? '' : 's' }}
                        </p>
                    </div>

                    @if ($loop->odd)
                        {{-- Image-led tiles --}}
                        <div class="mt-10 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($category['services'] as $service)
                                <x-service-tile :service="$service" />
                            @endforeach
                        </div>
                    @else
                        {{-- Directory rows --}}
                        <div class="mt-4">
                            @foreach ($category['services'] as $index => $service)
                                <x-service-card :service="$service" :index="$index" />
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <x-cta-band
        eyebrow="Can’t find what you need?"
        title="Ask us — we’ll find the right fit"
        lead="If your need doesn’t match a listed service, tell us what’s happening at home. We’ll recommend the right approach or point you to a specialist who can help."
    />
</x-layout>
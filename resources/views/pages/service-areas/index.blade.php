<x-layout
    title="Service Areas — Coverage Citywide"
    metaDescription="HomeFix serves homes across Central District, Green Hills, Riverside District, Old Town, Northside Suburbs, and more. Check your area and request a service."
>
    <x-page-hero
        eyebrow="Service areas"
        title="Serving homes citywide"
        lead="Our teams run regular routes across every neighbourhood we serve — bringing the same standard of care to apartments, townhouses, and family homes alike."
        tone="cream"
    />

    {{-- COVERAGE --}}
    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <div class="relative overflow-hidden border border-line bg-cream/40">
                    <div class="texture-reticule aspect-square w-full sm:aspect-[5/4]"></div>
                    <div class="absolute inset-0 grid place-items-center">
                        <div class="flex flex-col items-center gap-2 text-center">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-sage-deep text-white">
                                <x-icon name="map-pin" class="h-4 w-4" />
                            </span>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-dark">Our coverage</p>
                        </div>
                    </div>
                    <p class="absolute bottom-3 left-3 right-3 text-center text-[0.7rem] text-ink-soft">
                        Coverage grows as our routes do — check the list, or just ask.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="kicker">Areas we serve</p>
                <ul class="mt-6 grid gap-px overflow-hidden border border-line bg-line sm:grid-cols-2">
                    @foreach ($areas as $area)
                        <li class="flex flex-col bg-paper px-6 py-6">
                            <h2 class="flex items-center gap-2.5 font-display text-lg font-semibold tracking-tight text-ink">
                                <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-sage-deep" />
                                {{ $area->name }}
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $area->description }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- NOT SURE --}}
    <section class="border-t border-line bg-cream/40">
        <div class="container-site grid items-center gap-8 py-14 sm:py-16 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-7">
                <h2 class="display-title-md">Not sure if we cover your street?</h2>
                <p class="mt-3 max-w-2xl text-[0.95rem] leading-relaxed text-ink-soft">
                    Our coverage grows alongside our routes. If your address isn’t listed, send a request or call us
                    and we’ll check availability for your area — we may already be able to help.
                </p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:justify-end">
                <a href="{{ route('service-request.create') }}" class="btn btn-primary btn-md">
                    Request a Service
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline btn-md">Contact Us</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-site">
            <div class="grid gap-10 border-t border-line pt-12 md:grid-cols-3">
                <div class="md:col-span-2">
                    <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Regular routes, dependable visits</h2>
                    <p class="mt-3 max-w-2xl text-[0.95rem] leading-relaxed text-ink-soft">
                        Because we run scheduled routes in each area, we can usually match your preferred weekly or
                        monthly rhythm — the same team, the same week, the same standard.
                    </p>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('how-it-works') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-sage-deep">
                        Read how we work
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
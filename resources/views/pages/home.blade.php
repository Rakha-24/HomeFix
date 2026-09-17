<x-layout
    title="Reliable Home Care, Done Right"
    metaDescription="HomeFix provides dependable home care and repair services — cleaning, AC maintenance, plumbing and electrical repair, furniture assembly, pest control, and more. Request a service today."
    ogImage="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267"
>
    @php
        $totalServices = $services->count();

        $workflowSteps = [
            ['title' => 'Send your request', 'text' => 'Tell us the service, your preferred dates, and a little about your home. Takes about two minutes.'],
            ['title' => 'We confirm the details', 'text' => 'A real person calls to confirm the scope and agree a schedule that suits you.'],
            ['title' => 'We do the work, carefully', 'text' => 'Our specialist arrives on time, works quietly and tidily, and checks the result before leaving.'],
        ];
    @endphp

    {{-- 01 HERO --}}
    <section class="relative overflow-hidden bg-paper">
        <div class="container-site grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-12 lg:gap-14 lg:py-24">
            <div class="lg:col-span-6 lg:pr-6">
                <p class="kicker">Home care you can rely on</p>
                <h1 class="display-title mt-4">
                    Reliable home care, done right.
                </h1>
                <p class="lede mt-6 max-w-xl">
                    From everyday cleaning to essential repairs, HomeFix is the one trusted team that keeps your home
                    clean, safe, comfortable, and running smoothly.
                </p>

                <div class="mt-9 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a href="{{ route('service-request.create') }}" class="btn btn-terra btn-lg">
                        Request a Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('services.index') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-ink transition hover:text-sage-deep">
                        Explore our services
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </a>
                </div>

                <dl class="mt-10 flex flex-wrap items-center gap-x-10 gap-y-3 border-t border-line pt-6 text-sm">
                    <div class="flex items-baseline gap-2">
                        <dt class="font-display text-xl font-semibold text-sage-deep">{{ $totalServices }}</dt>
                        <dd class="text-ink-soft">home services</dd>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <dt class="font-display text-xl font-semibold text-sage-deep">{{ $featuredProjects->count() }}</dt>
                        <dd class="text-ink-soft">featured projects</dd>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <dt class="font-display text-xl font-semibold text-sage-deep">{{ $testimonialCount }}+</dt>
                        <dd class="text-ink-soft">happy homeowners</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-6">
                <figure class="lg:ml-auto lg:max-w-xl xl:max-w-2xl">
                    <div class="figure aspect-[4/3]">
                        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80"
                             alt="A bright, well-cared-for living room interior after a HomeFix clean"
                             class="h-full w-full object-cover" />
                    </div>
                    <figcaption class="mt-3 flex justify-between gap-4 text-xs text-ink-soft">
                        <span>A living room after a HomeFix deep clean.</span>
                        <span class="shrink-0">Central District · 2026</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- 02 WHO WE ARE --}}
    <section class="border-y border-line bg-cream/50">
        <div class="container-site grid gap-10 py-16 lg:grid-cols-12 lg:gap-12 lg:py-20">
            <div class="lg:col-span-5">
                <p class="kicker">Who we are</p>
                <h2 class="display-title-md mt-3">
                    A home is easier to live in when the people caring for it care.
                </h2>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <p class="lede">
                    HomeFix is a home services company, not a marketplace. One accountable team cleans, repairs, and
                    maintains homes across the city — trained specialists who treat every house like their own:
                    cleanly, quietly, and completely.
                </p>
                <p class="mt-4 text-base leading-relaxed text-ink-soft">
                    No juggling providers, no repeating your story, no fine print. You call one company and get one
                    standard of care, visit after visit.
                </p>

                <dl class="mt-9 grid grid-cols-3 gap-6 border-t border-line pt-7">
                    <div>
                        <dt class="stat-primary">{{ $totalServices }}</dt>
                        <dd class="mt-1 text-sm text-ink-soft">services offered</dd>
                    </div>
                    <div>
                        <dt class="stat-primary">{{ $featuredProjects->count() }}+</dt>
                        <dd class="mt-1 text-sm text-ink-soft">featured projects</dd>
                    </div>
                    <div>
                        <dt class="stat-primary">{{ $testimonialCount }}+</dt>
                        <dd class="mt-1 text-sm text-ink-soft">happy homeowners</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- 03 SERVICES --}}
    <section class="section" aria-labelledby="services-heading">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-heading
                    eyebrow="Our services"
                    title="Everything your home needs, under one roof"
                    lead="Ten practical services for daily living, deep resets, repairs, and seasonal upkeep — each delivered by a dedicated, caring team."
                    align="left"
                />
            </div>

            <div class="mt-12">
                @foreach ($services as $index => $service)
                    <x-service-card :service="$service" :index="$index" />
                @endforeach

                <a href="{{ route('service-request.create') }}"
                   class="group flex items-baseline justify-between gap-6 border-t border-line py-7 sm:py-8">
                    <div>
                        <h3 class="display-title-sm transition group-hover:text-sage-deep">Not sure where to start?</h3>
                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-soft">
                            Tell us what’s happening at home and we’ll recommend the right service — no account, no obligation.
                        </p>
                    </div>
                    <span class="hidden shrink-0 inline-flex items-center gap-1.5 text-sm font-semibold text-sage-deep sm:inline-flex">
                        Ask HomeFix
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- 04 PROJECTS --}}
    <section class="section pt-0" aria-labelledby="projects-heading">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-heading
                    eyebrow="Recent work"
                    title="Projects we’re proud of"
                    lead="A look at real homes we’ve cared for — from deep resets to essential repairs and seasonal refreshes."
                    align="left"
                />
                <a href="{{ route('projects.index') }}" class="group inline-flex items-center gap-1.5 pb-1 text-sm font-semibold text-sage-deep">
                    View all projects
                    <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </a>
            </div>

            @if ($featuredProjects->isNotEmpty())
                @php [$large, $tiles] = [$featuredProjects->first(), $featuredProjects->slice(1, 3)]; @endphp

                <div class="mt-12 grid gap-7 lg:grid-cols-3 lg:gap-8">
                    <div class="lg:col-span-2">
                        <x-project-card :project="$large" className="lg:h-full" aspect="aspect-[16/10]" />
                    </div>
                    <div class="space-y-7 lg:space-y-8">
                        @foreach ($tiles as $tile)
                            <x-project-card :project="$tile" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 05 HOW IT WORKS --}}
    <section class="band-dark border-t border-sage-dark" aria-labelledby="how-heading">
        <div class="container-site py-16 sm:py-20 lg:py-24">
            <div class="max-w-2xl">
                <p class="kicker text-white/60">How it works</p>
                <h2 id="how-heading" class="display-title-md mt-3 text-white">From request to done, without the fuss.</h2>
            </div>
            <div class="mt-10">
                <x-steps-grid :steps="$workflowSteps" />
            </div>
        </div>
    </section>

    {{-- 06 SERVICE AREAS --}}
    <section class="section" aria-labelledby="areas-heading">
        <div class="container-site grid gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-5">
                <p class="kicker">Service areas</p>
                <h2 id="areas-heading" class="display-title-md mt-3">Serving homes citywide</h2>
                <p class="mt-4 text-base leading-relaxed text-ink-soft">
                    From the Central District to the quiet suburbs, our teams run regular routes across every
                    neighbourhood we serve — apartments, townhouses, and family homes alike.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('service-request.create') }}" class="btn btn-primary btn-md">
                        Request a Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('service-areas') }}" class="btn btn-outline btn-md">See all areas</a>
                </div>
            </div>

            <div class="lg:col-span-6 lg:col-start-7">
                <ul class="grid gap-px overflow-hidden border border-line bg-line sm:grid-cols-2">
                    @foreach ($serviceAreas as $area)
                        <li class="flex items-center justify-between gap-3 bg-paper px-5 py-4">
                            <span class="text-sm font-medium text-ink">{{ $area->name }}</span>
                            <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-sage-deep" />
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-sm text-ink-soft">
                    Don’t see your street?
                    <a href="{{ route('service-areas') }}" class="link-underline">Check the full list</a>
                    — coverage grows as our routes do.
                </p>
            </div>
        </div>
    </section>

    {{-- 07 TESTIMONIALS --}}
    <section class="section pt-0 border-t border-line bg-cream/30" aria-labelledby="testimonials-heading">
        <div class="container-site">
            <p class="kicker mt-16">What homeowners say</p>
            <h2 id="testimonials-heading" class="display-title-md mt-3">We measure our work by how it feels to walk into your home afterwards.</h2>

            <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-14">
                @if ($testimonials->isNotEmpty())
                    <div class="lg:col-span-7">
                        <x-testimonial-card :testimonial="$testimonials[0]" featured />
                    </div>
                    <div class="grid gap-8 lg:col-span-5">
                        @foreach ($testimonials->slice(1, 2) as $testimonial)
                            <x-testimonial-card :testimonial="$testimonial" />
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 08 FINAL CTA --}}
    <x-cta-band
        eyebrow="Ready when you are"
        title="Let’s take one thing off your list"
        lead="Tell us what your home needs and our team will confirm the details and get you scheduled. No marketplace, no hidden steps — just care, done right."
    />
</x-layout>
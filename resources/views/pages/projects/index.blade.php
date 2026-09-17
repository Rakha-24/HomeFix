<x-layout
    title="Our Projects — Real Homes We’ve Cared For"
    metaDescription="Browse recent HomeFix projects: deep cleans, move-in preparation, AC maintenance, repairs, and home refresh work across the city."
>
    @php
        $spotlight = $featuredProjects->first();
        $others = $projects->where('id', '!=', $spotlight?->id)->values();
    @endphp

    <x-page-hero
        eyebrow="Recent work"
        title="Behind every project is a home"
        lead="Clean, careful, complete — here’s a look at real homes we’ve cared for recently, from deep resets and move-ins to repairs and seasonal upkeep."
    />

    @if ($spotlight)
        <section class="border-t border-line bg-cream/40">
            <div class="container-site py-12 sm:py-16 lg:py-20">
                <p class="kicker">Featured project</p>
                <article class="mt-6 grid gap-8 lg:grid-cols-12 lg:gap-12">
                    <a href="{{ route('projects.show', $spotlight) }}" class="group block overflow-hidden lg:col-span-8 focus-visible:outline-none">
                        <div class="figure aspect-[16/10]">
                            <img src="{{ img_url($spotlight->cover_image, ['auto' => 'format', 'fit' => 'crop', 'w' => 1400, 'q' => 80]) }}"
                                 alt="{{ $spotlight->title }}"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02]" />
                        </div>
                    </a>
                    <div class="flex flex-col justify-end lg:col-span-4">
                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-ink-soft">
                            {{ $spotlight->service?->name ?? 'HomeFix Service' }}
                            <span class="mx-1.5 text-ink/25" aria-hidden="true">/</span>
                            {{ $spotlight->location }}
                        </p>
                        <h1 class="display-title-md mt-3">{{ $spotlight->title }}</h1>
                        <p class="mt-4 text-[0.95rem] leading-relaxed text-ink-soft">{{ $spotlight->summary }}</p>
                        <p class="mt-6">
                            <a href="{{ route('projects.show', $spotlight) }}" class="group/link inline-flex items-center gap-1.5 text-sm font-semibold text-sage-deep">
                                Read this project
                                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover/link:translate-x-1" />
                            </a>
                        </p>
                    </div>
                </article>
            </div>
        </section>
    @endif

    <section class="section" aria-labelledby="all-projects-heading">
        <div class="container-site">
            <h2 id="all-projects-heading" class="sr-only">All projects</h2>

            <div class="grid gap-x-8 gap-y-12 sm:grid-cols-2">
                @foreach ($others as $project)
                    <x-project-card :project="$project"
                                    :className="$loop->even ? 'sm:translate-y-12 sm:mb-12' : ''" />
                @endforeach
            </div>

            <div class="mt-20 border-t border-line pt-10 sm:pt-12 lg:grid lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <h2 class="pt-2 font-display text-2xl font-semibold tracking-tight text-ink sm:text-[1.75rem]">Want results like these in your home?</h2>
                    <p class="mt-3 max-w-xl text-[0.95rem] leading-relaxed text-ink-soft">Tell us what your home needs and we’ll confirm the details and get you scheduled.</p>
                </div>
                <div class="mt-6 lg:col-span-4 lg:mt-0 lg:text-right">
                    <a href="{{ route('service-request.create') }}" class="btn btn-primary btn-lg">
                        Request a Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
<x-layout
    :title="$project->title"
    :metaDescription="$project->summary"
    :ogImage="img_url($project->cover_image, ['auto' => 'format', 'fit' => 'crop', 'w' => 1200, 'q' => 80])"
>
    <x-breadcrumb :items="[
        ['label' => 'Projects', 'url' => route('projects.index')],
        ['label' => $project->title, 'current' => true],
    ]" />

    {{-- HEADER --}}
    <section class="border-b border-line">
        <div class="container-site grid gap-12 py-12 sm:py-16 lg:grid-cols-12 lg:gap-14 lg:py-20">
            <div class="lg:col-span-6">
                <p class="text-xs font-medium uppercase tracking-[0.16em] text-ink-soft">
                    {{ $project->service?->name ?? 'HomeFix Service' }}
                    <span class="mx-1.5 text-ink/25" aria-hidden="true">/</span>
                    {{ $project->location }}
                </p>
                <h1 class="page-title mt-4">{{ $project->title }}</h1>
                <p class="lede mt-5">{{ $project->summary }}</p>

                <div class="mt-9 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a href="{{ route('service-request.create', ['service' => $project->service?->slug]) }}" class="btn btn-primary btn-lg">
                        Request a Similar Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    @if ($project->service)
                        <a href="{{ route('services.show', $project->service) }}" class="btn btn-outline btn-lg">About {{ $project->service->name }}</a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-6">
                <figure class="lg:ml-auto lg:max-w-xl">
                    <div class="figure aspect-[4/3]">
                        <img src="{{ img_url($project->cover_image, ['auto' => 'format', 'fit' => 'crop', 'w' => 1200, 'q' => 80]) }}"
                             alt="{{ $project->title }}"
                             class="h-full w-full object-cover" />
                    </div>
                    <figcaption class="mt-3 text-xs text-ink-soft">{{ $project->location }} · HomeFix</figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- STORY + DETAILS --}}
    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-7">
                <p class="kicker">How it went</p>
                <div class="mt-5 space-y-10">
                    <div class="border-t-2 border-line pt-6">
                        <h2 class="flex items-baseline gap-4 font-display text-lg font-semibold tracking-tight text-ink">
                            <span class="serial text-xl" aria-hidden="true">01</span>
                            The challenge
                        </h2>
                        <p class="mt-3 text-base leading-relaxed text-ink-soft">{{ $project->challenge }}</p>
                    </div>
                    <div class="border-t-2 border-line pt-6">
                        <h2 class="flex items-baseline gap-4 font-display text-lg font-semibold tracking-tight text-ink">
                            <span class="serial text-xl" aria-hidden="true">02</span>
                            What we did
                        </h2>
                        <p class="mt-3 text-base leading-relaxed text-ink-soft">{{ $project->solution }}</p>
                    </div>
                    <div class="border-t-2 border-sage-deep pt-6">
                        <h2 class="flex items-baseline gap-4 font-display text-lg font-semibold tracking-tight text-ink">
                            <span class="serial text-xl" aria-hidden="true">03</span>
                            The result
                        </h2>
                        <p class="mt-3 text-base leading-relaxed text-ink-soft">{{ $project->result }}</p>
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-5">
                <div class="border-t-2 border-sage-deep pt-6">
                    <h2 class="display-title-sm">Project details</h2>
                    <dl class="mt-6">
                        <div class="flex items-baseline justify-between gap-6 border-b border-line py-4">
                            <dt class="text-sm text-ink-soft">Service</dt>
                            <dd class="text-right text-sm font-semibold text-ink">
                                <a href="{{ $project->service ? route('services.show', $project->service) : '#' }}"
                                   @class(['link-underline' => $project->service])>
                                    {{ $project->service?->name ?? 'HomeFix Service' }}
                                </a>
                            </dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-6 border-b border-line py-4">
                            <dt class="text-sm text-ink-soft">Location</dt>
                            <dd class="text-right text-sm font-semibold text-ink">{{ $project->location }}</dd>
                        </div>
                        <div class="border-b border-line py-4">
                            <dt class="text-sm text-ink-soft">Outcome</dt>
                            <dd class="mt-2 text-[0.95rem] font-medium leading-relaxed text-ink">{{ $project->result }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('service-request.create', ['service' => $project->service?->slug]) }}" class="btn btn-primary btn-md mt-7">
                        Request a Similar Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </aside>
        </div>
    </section>

    {{-- GALLERY --}}
    @if (! empty($project->gallery))
        <section class="section border-t border-line bg-cream/50 pt-0" aria-labelledby="gallery-heading">
            <div class="container-site py-16 sm:py-20">
                <p class="kicker">Gallery</p>
                <h2 id="gallery-heading" class="display-title-md mt-3">Seeing the work up close</h2>
                <div class="mt-10 grid gap-px overflow-hidden border border-line bg-line sm:grid-cols-3">
                    @foreach ($project->gallery as $image)
                        <figure class="bg-paper">
                            <img src="{{ img_url($image, ['auto' => 'format', 'fit' => 'crop', 'w' => 800, 'q' => 75]) }}"
                                 alt="Photo from the {{ $project->title }} project"
                                 loading="lazy"
                                 class="aspect-[4/3] w-full object-cover" />
                        </figure>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-ink-soft">A look at the finished result, room by room.</p>
            </div>
        </section>
    @endif

    {{-- OTHER PROJECTS --}}
    @if ($otherProjects->isNotEmpty())
        <section class="section" aria-labelledby="other-projects-heading">
            <div class="container-site">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <x-section-heading
                        eyebrow="Keep exploring"
                        title="More projects"
                        align="left"
                    />
                    <a href="{{ route('projects.index') }}" class="group inline-flex items-center gap-1.5 pb-1 text-sm font-semibold text-sage-deep">
                        View all projects
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </a>
                </div>
                <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                    @foreach ($otherProjects as $other)
                        <x-project-card :project="$other" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band
        eyebrow="Inspired by this project"
        title="Your home could be next"
        lead="Similar work starts with one simple request. Share what your home needs and we’ll take care of the rest."
    />
</x-layout>
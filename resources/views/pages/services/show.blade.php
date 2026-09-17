<x-layout
    :title="$service->name"
    :metaDescription="$service->short_description"
    :ogImage="img_url($service->image_path, ['auto' => 'format', 'fit' => 'crop', 'w' => 1200, 'q' => 80])"
>
    @php
        $workflow = [
            ['title' => 'Request this service', 'text' => 'Tell us what you need and your preferred date and time.'],
            ['title' => 'We review the scope', 'text' => 'We confirm what suits your home — no more, no less.'],
            ['title' => 'We confirm the details', 'text' => 'A quick call to agree timing and any specifics.'],
            ['title' => 'We get it done', 'text' => 'Our team arrives on time, works carefully, and confirms it’s right.'],
        ];
    @endphp

    <x-breadcrumb :items="[
        ['label' => 'Services', 'url' => route('services.index')],
        ['label' => $service->name, 'current' => true],
    ]" />

    {{-- HEADER --}}
    <section class="border-b border-line">
        <div class="container-site grid gap-12 py-12 sm:py-16 lg:grid-cols-12 lg:gap-14 lg:py-20">
            <div class="lg:col-span-6">
                <p class="flex flex-wrap items-center gap-3">
                    <span class="kicker">{{ $service->categoryLabel() }}</span>
                    @if ($service->is_featured)
                        <span class="tag">Featured service</span>
                    @endif
                </p>
                <h1 class="page-title mt-4">{{ $service->name }}</h1>
                <p class="lede mt-5">{{ $service->short_description }}</p>

                <div class="mt-9 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a href="{{ route('service-request.create', ['service' => $service->slug]) }}" class="btn btn-primary btn-lg">
                        Request This Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('contact') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-ink transition hover:text-sage-deep">
                        Ask a question first
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </a>
                </div>

                <p class="mt-6 text-sm text-ink-soft">No account, no payment, no obligation — just a request and a phone call.</p>
            </div>

            <div class="lg:col-span-6">
                <figure class="lg:ml-auto lg:max-w-xl">
                    <div class="figure aspect-[4/3]">
                        <img src="{{ img_url($service->image_path, ['auto' => 'format', 'fit' => 'crop', 'w' => 1100, 'q' => 80]) }}"
                             alt="{{ $service->name }}"
                             class="h-full w-full object-cover" />
                    </div>
                    <figcaption class="mt-3 text-xs text-ink-soft">{{ $service->name }} — {{ $service->categoryLabel() }}</figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- ABOUT + PROBLEMS --}}
    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-7">
                <p class="kicker">About this service</p>
                <div class="prose-body mt-5">
                    @foreach (explode("\n\n", $service->description) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <aside class="lg:col-span-5">
                <div class="border-t-2 border-sage-deep pt-6">
                    <h2 class="display-title-sm">What we can help with</h2>
                    <ul class="mt-6 space-y-3.5">
                        @foreach ($service->problems as $problem)
                            <li class="flex items-start gap-3 border-b border-line pb-3.5 text-[0.95rem] text-ink">
                                <x-icon name="check" class="mt-1 h-4 w-4 shrink-0 text-sage-deep" />
                                <span>{{ $problem }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </section>

    {{-- SCOPE + BENEFITS --}}
    <section class="border-y border-line bg-cream/50">
        <div class="container-site grid gap-12 py-16 sm:grid-cols-2 lg:gap-14 lg:py-20">
            <div>
                <p class="kicker">What’s included</p>
                <h2 class="display-title-sm mt-3">The scope of work</h2>
                <ul class="mt-6 space-y-3.5">
                    @foreach ($service->scope_of_work as $item)
                        <li class="flex items-start gap-3 border-b border-line pb-3.5 text-[0.95rem] text-ink">
                            <x-icon name="check" class="mt-1 h-4 w-4 shrink-0 text-sage-deep" />
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="kicker kicker-terra">Why homeowners choose it</p>
                <h2 class="display-title-sm mt-3">What you get</h2>
                <ul class="mt-6 space-y-3.5">
                    @foreach ($service->benefits as $benefit)
                        <li class="flex items-start gap-3 border-b border-line pb-3.5 text-[0.95rem] text-ink">
                            <x-icon name="check" class="mt-1 h-4 w-4 shrink-0 text-terra-deep" />
                            <span>{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- WORKFLOW --}}
    <section class="section" aria-labelledby="workflow-heading">
        <div class="container-site">
            <x-section-heading
                eyebrow="How it works"
                title="A simple flow, from request to done"
                lead="No apps to configure, no accounts to make. Just one clear conversation and a date that works for you."
            />

            <ol class="mt-12 grid gap-10 border-t border-line pt-0 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                @foreach ($workflow as $index => $step)
                    <li class="border-t-2 border-line pt-6 transition-[border-color] duration-200 hover:border-sage-deep">
                        <span class="serial text-3xl" aria-hidden="true">0{{ $index + 1 }}</span>
                        <h3 class="mt-3 font-display text-lg font-semibold tracking-tight text-ink">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ --}}
    @if ($service->faqs->isNotEmpty())
        <section class="section border-t border-line bg-cream/30 pt-0" aria-labelledby="faq-heading">
            <div class="container-site py-16 sm:py-20">
                <x-faq-list :faqs="$service->faqs->map(fn ($f) => ['question' => $f->question, 'answer' => $f->answer])->toArray()"
                            heading="Frequently asked questions" />
            </div>
        </section>
    @endif

    {{-- RELATED PROJECTS --}}
    @if ($relatedProjects->isNotEmpty())
        <section class="section" aria-labelledby="projects-from-service-heading">
            <div class="container-site">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <x-section-heading
                        eyebrow="Related work"
                        title="{{ $service->name }} in action"
                        align="left"
                    />
                    <a href="{{ route('projects.index') }}" class="group inline-flex items-center gap-1.5 pb-1 text-sm font-semibold text-sage-deep">
                        View all projects
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </a>
                </div>
                <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                    @foreach ($relatedProjects->take(3) as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- RELATED SERVICES --}}
    @if ($relatedServices->isNotEmpty())
        <section class="section border-t border-line pt-0" aria-labelledby="related-services-heading">
            <div class="container-site">
                <x-section-heading
                    eyebrow="Keep exploring"
                    title="More {{ strtolower($service->categoryLabel()) }}"
                    align="left"
                />
                <div class="mt-8 grid gap-x-14 md:grid-cols-2">
                    @foreach ($relatedServices as $related)
                        <div class="border-t border-line py-6">
                            <a href="{{ route('services.show', $related) }}" class="group flex items-baseline justify-between gap-6">
                                <h3 class="display-title-sm transition group-hover:text-sage-deep">{{ $related->name }}</h3>
                                <x-icon name="arrow-right" class="h-4 w-4 shrink-0 text-sage-deep transition group-hover:translate-x-1" />
                            </a>
                            <p class="mt-2 max-w-lg text-sm leading-relaxed text-ink-soft">{{ $related->short_description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band
        eyebrow="Ready to book"
        :title="'Request '.$service->name"
        lead="Tell us about your home and preferred timing. We’ll review your request and confirm the details with a real person — usually within one business day."
    />
</x-layout>
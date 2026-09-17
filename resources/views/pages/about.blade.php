<x-layout
    title="About HomeFix — The company behind the care"
    metaDescription="Learn about HomeFix: our story, vision and mission, the values behind our team, and the working standards that define how we care for your home."
    ogImage="https://images.unsplash.com/photo-1581092160562-40aa08e78837"
>
    @php
        $values = [
            ['kicker' => 'Value 01', 'title' => 'Caring first', 'text' => 'Every home is someone’s life. We approach each visit with kindness, respect, and a genuine interest in getting it right.'],
            ['kicker' => 'Value 02', 'title' => 'Honesty', 'text' => 'We tell you what we find, what we plan to do, and what something does and doesn’t involve. No scare tactics, no surprise upsells.'],
            ['kicker' => 'Value 03', 'title' => 'Workmanship', 'text' => 'Careful, neat, thorough work — completed to a standard we would want in our own homes.'],
            ['kicker' => 'Value 04', 'title' => 'Accountability', 'text' => 'We are a team, not a marketplace. When something goes wrong, there is always a person to speak with and make it right.'],
        ];

        $standards = [
            'Trained and background-checked specialists',
            'A checklist for every visit, reviewed before we leave',
            'Family- and pet-safe products and methods',
            'Protective covers and clean workspaces during repairs',
            'Clear communication before, during, and after',
            'A follow-up so you can tell us how it went',
        ];
    @endphp

    <x-page-hero
        eyebrow="About HomeFix"
        title="We help homes feel cared for."
        lead="HomeFix is a home services company built on a simple idea: the people who care for your home should genuinely care. That principle guides how we clean, repair, and maintain the places families live."
    />

    {{-- STORY --}}
    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-14">
            <figure class="lg:col-span-6">
                <div class="figure aspect-[4/3]">
                    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1100&q=80"
                         alt="A HomeFix specialist cleaning a home with care"
                         loading="lazy"
                         class="h-full w-full object-cover" />
                </div>
                <figcaption class="mt-3 text-xs text-ink-soft">The HomeFix standard: quiet, tidy, complete.</figcaption>
            </figure>

            <div class="lg:col-span-6">
                <p class="kicker">Our story</p>
                <h2 class="display-title-md mt-3">Born from a weekend of bad service</h2>
                <div class="prose-body mt-6">
                    <p>
                        HomeFix began after our founder spent a frustrating stretch trying to find a single team that
                        could look after an ageing family home — one company for cleaning, another for repairs, a third
                        for the garden, each with a different app, a different phone number, and a different idea of
                        what “done” meant.
                    </p>
                    <p>
                        So we built the company we wished existed: practical services for everything a home needs,
                        delivered by one accountable team of trained, careful professionals — and priced honestly, with
                        no surprises.
                    </p>
                    <p>
                        Today HomeFix helps homeowners keep their homes clean, safe, comfortable, and running smoothly.
                        Same promise, same team, one home at a time.
                    </p>
                </div>

                <dl class="mt-9 grid grid-cols-3 gap-6 border-t border-line pt-7">
                    <div>
                        <dt class="stat-primary">{{ $serviceCount }}</dt>
                        <dd class="mt-1 text-sm text-ink-soft">practical services</dd>
                    </div>
                    <div>
                        <dt class="stat-primary">{{ $projectCount }}</dt>
                        <dd class="mt-1 text-sm text-ink-soft">featured projects</dd>
                    </div>
                    <div>
                        <dt class="stat-primary">100%</dt>
                        <dd class="mt-1 text-sm text-ink-soft">care on every visit</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- VISION & MISSION --}}
    <section class="border-y border-line bg-cream/50">
        <div class="container-site grid gap-10 py-16 sm:grid-cols-2 lg:py-20 lg:gap-14">
            <div class="border-t-2 border-sage-deep pt-6">
                <p class="kicker">Our vision</p>
                <h2 class="display-title-sm mt-3">A world where every home feels cared for.</h2>
                <p class="mt-4 text-base leading-relaxed text-ink-soft">
                    Where no repair, clean, or small task is left to accumulate because there was never a trusted team
                    to call.
                </p>
            </div>
            <div class="border-t-2 border-terra pt-6">
                <p class="kicker kicker-terra">Our mission</p>
                <h2 class="display-title-sm mt-3">To keep homes clean, safe, and comfortable.</h2>
                <p class="mt-4 text-base leading-relaxed text-ink-soft">
                    Through dependable, professional services — delivered with honesty, care, and respect for the
                    people who live there.
                </p>
            </div>
        </div>
    </section>

    {{-- VALUES --}}
    <section class="section" aria-labelledby="values-heading">
        <div class="container-site">
            <x-section-heading
                eyebrow="Our values"
                title="The principles behind every visit"
                lead="Four commitments shape how we schedule, how we work, and how we follow up."
            />

            <div class="mt-12 grid gap-x-14 gap-y-0 border-t border-line md:grid-cols-2">
                @foreach ($values as $value)
                    <div class="border-b border-line py-8 md:pr-10">
                        <p class="kicker">{{ $value['kicker'] }}</p>
                        <h3 class="display-title-sm mt-2">{{ $value['title'] }}</h3>
                        <p class="mt-2.5 max-w-lg text-[0.95rem] leading-relaxed text-ink-soft">{{ $value['text'] }}</p>
                    </div>
                @endforeach
                <div class="hidden md:block"></div>
            </div>
        </div>
    </section>

    {{-- STANDARDS --}}
    <section class="border-y border-line bg-cream/50" aria-labelledby="standards-heading">
        <div class="container-site grid gap-10 py-16 lg:grid-cols-12 lg:gap-12 lg:py-20">
            <div class="lg:col-span-6">
                <p class="kicker">Working standards</p>
                <h2 id="standards-heading" class="display-title-md mt-3">The standard we hold ourselves to</h2>
                <p class="mt-4 text-base leading-relaxed text-ink-soft">
                    Consistency is what turns a service into something you can rely on. Our specialists follow a clear,
                    repeatable standard on every visit — then add the care that makes it feel personal.
                </p>
                <div class="mt-8">
                    <a href="{{ route('services.index') }}" class="btn btn-primary btn-md">
                        Explore Services
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <ul class="grid gap-px overflow-hidden border border-line bg-line lg:col-span-6">
                @foreach ($standards as $standard)
                    <li class="flex items-center gap-3 bg-paper px-5 py-4 text-[0.95rem] text-ink">
                        <x-icon name="check" class="h-4 w-4 shrink-0 text-sage-deep" />
                        <span>{{ $standard }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- TEAM --}}
    <section class="section" aria-labelledby="team-heading">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-14">
            <div class="hidden lg:grid lg:col-span-5 lg:grid-cols-2 lg:gap-5">
                <div class="figure aspect-[3/4]">
                    <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=800&q=80"
                         alt="A HomeFix technician carrying out a service with care"
                         loading="lazy"
                         class="h-full w-full object-cover" />
                </div>
                <div class="figure mt-10 aspect-[3/4]">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80"
                         alt="A HomeFix specialist wearing professional uniform"
                         loading="lazy"
                         class="h-full w-full object-cover" />
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="kicker">Meet the team</p>
                <h2 id="team-heading" class="display-title-md mt-3">Professionals who treat your home like their own</h2>
                <div class="prose-body mt-6">
                    <p>
                        Our specialists are trained in their craft, background-checked, and equipped with quality tools.
                        As a company — not a marketplace — we invest in their training, pay them fairly, and keep them
                        on stable schedules so the same trusted faces return to your home.
                    </p>
                    <p>
                        That stability matters: a team member who knows your home notices the sticky hinge you stopped
                        noticing, asks the right question, and delivers care consistent with the standards we set.
                    </p>
                </div>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('service-request.create') }}" class="btn btn-primary btn-md">
                        Request a Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline btn-md">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <x-cta-band
        eyebrow="Get to know us firsthand"
        title="Experience the HomeFix difference"
        lead="Whether it’s a one-time deep clean or an ongoing maintenance rhythm, we’d be glad to care for your home."
    />
</x-layout>
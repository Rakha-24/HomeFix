<x-layout
    title="How It Works — A Simple Process, From Request to Done"
    metaDescription="How HomeFix works: send a request, we review and confirm details with you, agree a schedule, complete the service, and follow up. Simple, clear, and personal."
>
    @php
        $steps = [
            ['title' => 'Send your request', 'text' => 'Tell us what your home needs using the request form — the service, preferred dates and times, your area, and any details or photos that help us understand.'],
            ['title' => 'We review your needs', 'text' => 'Our team reviews every request carefully. We match your situation to the right service and note anything that deserves special attention.'],
            ['title' => 'We contact you to confirm', 'text' => 'A real person reaches out — by phone or email, whichever you prefer — to confirm the details and answer any questions you have.'],
            ['title' => 'The schedule is agreed', 'text' => 'Together we agree on a date and time window that suits you. We always confirm the appointment before the visit.'],
            ['title' => 'We arrive and complete the work', 'text' => 'Our specialist arrives on time, works carefully and quietly, and checks the result before wrapping up. You’ll always know what was done.'],
            ['title' => 'You receive the result', 'text' => 'You see the result that day — and we follow up afterwards so you can share feedback or ask for anything more.'],
        ];

        $expectations = [
            ['stage' => 'Before the visit', 'text' => 'We confirm the date, time window, and scope so nothing is a surprise. You’ll get a straightforward summary of what to expect.'],
            ['stage' => 'During the visit', 'text' => 'Our specialist arrives on time, keeps the workspace tidy, and works through the agreed scope — checking in if anything needs a decision.'],
            ['stage' => 'After the visit', 'text' => 'We confirm the work is complete and invite your feedback. If anything isn’t right, tell us and we’ll make it right.'],
        ];

        $faqs = [
            ['question' => 'How quickly will you get back to me?', 'answer' => 'We review requests during business hours and typically respond within one business day — usually sooner. If your need is urgent, mention it in the details and we’ll prioritise it.'],
            ['question' => 'Do I need to create an account?', 'answer' => 'No. HomeFix is a service company, not an app. You send a request, we call to confirm, and that’s the whole process. No account, no dashboard, no subscriptions.'],
            ['question' => 'Can I request a specific day or time?', 'answer' => 'Yes. Tell us your preferred date and time window on the request form. We’ll confirm availability and agree the final schedule together.'],
            ['question' => 'What if I need to change or cancel?', 'answer' => 'Life happens. Let us know as early as possible by phone or email and we’ll reschedule or cancel without fuss. No fees for reasonable changes.'],
            ['question' => 'How will I know the work is done well?', 'answer' => 'Every visit follows a clear checklist that we review before leaving. After the work, we follow up so you can confirm the result or raise anything we missed.'],
        ];
    @endphp

    <x-page-hero
        eyebrow="How it works"
        title="Simple by design, personal by choice."
        lead="No app to install, no account to create, no marketplace to navigate. Just six clear steps between your request and a well-cared-for home."
        tone="cream"
    />

    {{-- STEPS --}}
    <section class="section">
        <div class="container-site">
            <p class="kicker">The process</p>
            <ol class="mt-8 max-w-3xl">
                @foreach ($steps as $index => $step)
                    <li class="grid gap-3 border-t border-line py-8 sm:grid-cols-12 sm:items-baseline sm:gap-6 sm:py-9">
                        <span class="serial sm:col-span-3 sm:text-2xl" aria-hidden="true">0{{ $index + 1 }}</span>
                        <div class="sm:col-span-9">
                            <h2 class="font-display text-xl font-semibold tracking-tight text-ink sm:text-2xl">{{ $step['title'] }}</h2>
                            <p class="mt-2 max-w-xl text-[0.95rem] leading-relaxed text-ink-soft">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- EXPECTATIONS --}}
    <section class="border-y border-line bg-cream/50" aria-labelledby="expectations-heading">
        <div class="container-site py-16 sm:py-20 lg:py-24">
            <x-section-heading
                eyebrow="What to expect"
                title="A predictable experience, start to finish"
                lead="The process works the same way for every home — so you always know what’s coming next."
            />
            <div class="mt-12 grid gap-10 border-t border-line md:grid-cols-3 md:gap-12">
                @foreach ($expectations as $index => $expectation)
                    <div class="border-t-2 border-line pt-6">
                        <p class="kicker">Stage 0{{ $index + 1 }}</p>
                        <h3 class="display-title-sm mt-2">{{ $expectation['stage'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink-soft sm:text-[0.95rem]">{{ $expectation['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="section" aria-labelledby="how-faq-heading">
        <div class="container-site">
            <x-faq-list :faqs="$faqs" heading="Frequently asked questions" />
        </div>
    </section>

    <section class="pb-16 sm:pb-20 lg:pb-24">
        <x-cta-band
            eyebrow="Ready to start?"
            title="Step one takes two minutes"
            lead="Send a request and a real person from our team will contact you to confirm the details. That’s the whole process."
        />
    </section>
</x-layout>
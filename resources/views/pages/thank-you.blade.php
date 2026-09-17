<x-layout
    title="Thank You — Your Request Has Been Received"
    metaDescription="Thank you for choosing HomeFix. Your service request has been received and our team will contact you shortly to confirm the details."
>
    <section class="bg-paper">
        <div class="container-site py-20 sm:py-28">
            <div class="mx-auto max-w-2xl">
                <span class="grid h-16 w-16 place-items-center rounded-full bg-sage-deep text-white">
                    <x-icon name="check" class="h-8 w-8" />
                </span>

                <p class="kicker mt-8">Request received</p>
                <h1 class="display-title mt-3">Thank you — we’ve got it from here.</h1>
                <p class="lede mt-5">
                    Your service request has been received and logged by our team. A real person will review it and
                    contact you — usually within one business day — to confirm the details and agree on a schedule
                    that suits you.
                </p>

                <ol class="mt-10">
                    @foreach ([
                        ['file', 'We review your request', 'during business hours.'],
                        ['phone', 'We call to confirm', 'details and agree the schedule.'],
                        ['check-circle', 'We do the work,', 'carefully and to our standard.'],
                    ] as $step)
                        <li class="flex items-center gap-4 border-t border-line py-5 last:border-b">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-sage-light text-sage-dark">
                                <x-icon :name="$step[0]" class="h-5 w-5" />
                            </span>
                            <p class="text-sm text-ink sm:text-[0.95rem]">
                                <span class="font-semibold">{{ $step[1] }}</span>
                                <span class="text-ink-soft">{{ $step[2] }}</span>
                            </p>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-10 flex flex-col items-center gap-3 sm:flex-row">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        Back to Home
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('services.index') }}" class="btn btn-outline btn-lg">Explore Services</a>
                </div>

                <p class="mt-8 text-sm text-ink-soft">
                    Something urgent in the meantime?
                    <a href="{{ route('contact') }}" class="link-underline">Contact us</a>.
                </p>
            </div>
        </div>
    </section>
</x-layout>
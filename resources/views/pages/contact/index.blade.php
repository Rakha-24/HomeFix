<x-layout
    title="Contact HomeFix — We’d Love to Hear From You"
    metaDescription="Contact HomeFix by phone or email, or send a message through our contact form. We're here Monday to Saturday to answer your home care questions."
>
    <x-page-hero
        eyebrow="Contact"
        title="We’re here when you need us"
        lead="Questions about a service, your area, or a visit already in progress — reach out and a real person will get back to you."
        tone="cream"
    />

    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-14">
            {{-- LEFT: INFO --}}
            <div class="lg:col-span-6">
                <dl class="border-t-2 border-sage-deep">
                    <div class="flex items-baseline justify-between gap-6 border-b border-line py-5">
                        <dt class="flex items-center gap-2 text-sm font-semibold text-ink">
                            <x-icon name="mail" class="h-4 w-4 text-sage-deep" />
                            Email us
                        </dt>
                        <dd><a href="mailto:hello@homefix.care" class="link-underline">hello@homefix.care</a></dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-6 border-b border-line py-5">
                        <dt class="flex items-center gap-2 text-sm font-semibold text-ink">
                            <x-icon name="phone" class="h-4 w-4 text-sage-deep" />
                            Call us
                        </dt>
                        <dd><a href="tel:+15550148200" class="link-underline">+1 (555) 014-8200</a></dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-6 border-b border-line py-5">
                        <dt class="flex items-center gap-2 text-sm font-semibold text-ink">
                            <x-icon name="clock" class="h-4 w-4 text-sage-deep" />
                            Operating hours
                        </dt>
                        <dd class="text-sm font-medium text-ink">Mon – Sat, 08:00 – 18:00</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-6 border-b border-line py-5">
                        <dt class="flex items-center gap-2 text-sm font-semibold text-ink">
                            <x-icon name="map-pin" class="h-4 w-4 text-sage-deep" />
                            Our office
                        </dt>
                        <dd class="text-right text-sm font-medium text-ink">Suite 12, 48 Market Lane, Central District</dd>
                    </div>
                </dl>

                <div class="relative mt-10 overflow-hidden border border-line bg-cream/40" role="img" aria-label="Map placeholder showing the HomeFix office in the Central District">
                    <div class="absolute inset-0 texture-reticule" aria-hidden="true"></div>
                    <div class="relative flex min-h-60 flex-col items-center justify-center p-8 text-center">
                        <span class="grid h-12 w-12 place-items-center rounded-full bg-sage-deep text-white">
                            <x-icon name="map-pin" class="h-5 w-5" />
                        </span>
                        <p class="mt-4 font-display text-lg font-semibold text-ink">HomeFix · Central District</p>
                        <p class="mt-1 max-w-xs text-sm text-ink-soft">
                            Office visits by arrangement — we spend most of our time in homes like yours.
                        </p>
                    </div>
                </div>

                <p class="mt-6 text-sm text-ink-soft">
                    Find us as <span class="font-semibold text-sage-deep">@homefix.care</span> on Instagram and Facebook.
                </p>
            </div>

            {{-- RIGHT: FORM --}}
            <div class="lg:col-span-6">
                <div class="border border-line bg-white p-7 sm:p-10">
                    <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Send us a message</h2>
                    <p class="mt-2 text-sm text-ink-soft">
                        Prefer to request a service? Use the
                        <a href="{{ route('service-request.create') }}" class="link-underline">service request form</a> instead.
                    </p>

                    <x-flash-alert />

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-7 space-y-5"
                          x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="label">Name <span class="text-terra-deep" aria-hidden="true">*</span></label>
                                <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required maxlength="255"
                                       placeholder="Your full name"
                                       @class(['input', 'input-error' => $errors->has('name')]) />
                                @error('name')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="contact-email" class="label">Email <span class="text-terra-deep" aria-hidden="true">*</span></label>
                                <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required maxlength="255"
                                       placeholder="you@example.com"
                                       @class(['input', 'input-error' => $errors->has('email')]) />
                                @error('email')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-phone" class="label">Phone <span class="text-ink-soft/60">(optional)</span></label>
                                <input type="tel" id="contact-phone" name="phone" value="{{ old('phone') }}" maxlength="32"
                                       placeholder="+1 555 000 0000"
                                       @class(['input', 'input-error' => $errors->has('phone')]) />
                                @error('phone')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="contact-subject" class="label">Subject <span class="text-terra-deep" aria-hidden="true">*</span></label>
                                <input type="text" id="contact-subject" name="subject" value="{{ old('subject') }}" required maxlength="255"
                                       placeholder="What’s this about?"
                                       @class(['input', 'input-error' => $errors->has('subject')]) />
                                @error('subject')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="label">Message <span class="text-terra-deep" aria-hidden="true">*</span></label>
                            <textarea id="contact-message" name="message" rows="5" required maxlength="5000"
                                      placeholder="Tell us how we can help…"
                                      @class(['textarea', 'textarea-error' => $errors->has('message')])>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" :disabled="submitting" class="btn btn-primary btn-lg w-full">
                            <span x-show="!submitting" class="inline-flex items-center gap-2">
                                Send Message
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </span>
                            <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                                Sending…
                                <span class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white" aria-hidden="true"></span>
                            </span>
                        </button>

                        <p class="text-center text-xs leading-relaxed text-ink-soft">
                            We only use your details to reply to your message. We never share your information.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="section border-t border-line bg-cream/40 pt-0">
        <div class="container-site py-12 sm:py-16">
            <div class="grid items-center gap-6 border-t-2 border-sage-deep pt-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <h2 class="display-title-sm">Need to plan a service instead?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">Send a service request and we’ll review, confirm, and schedule it for you.</p>
                </div>
                <div class="lg:col-span-4 lg:text-right">
                    <a href="{{ route('service-request.create') }}" class="btn btn-primary btn-md">
                        Request a Service
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
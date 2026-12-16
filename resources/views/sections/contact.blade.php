<figure class="contact-image-figure">
    <picture class="image-frame contact-image-frame">
        <source
            media="(max-width: 767px)"
            srcset="{{ asset('images/responsive/serverRack-mobile-480.jpg') }} 480w, {{ asset('images/responsive/serverRack-mobile-960.jpg') }} 960w, {{ asset('images/responsive/serverRack-mobile-1600.jpg') }} 1600w, {{ asset('images/responsive/serverRack-mobile-2400.jpg') }} 2400w"
            sizes="100vw"
        >
        <img
            class="editorial-image contact-image"
            src="{{ asset('images/serverRack.jpg') }}"
            srcset="{{ asset('images/responsive/serverRack-wide-480.jpg') }} 480w, {{ asset('images/responsive/serverRack-wide-960.jpg') }} 960w, {{ asset('images/responsive/serverRack-wide-1600.jpg') }} 1600w, {{ asset('images/responsive/serverRack-wide-2400.jpg') }} 2400w"
            sizes="100vw"
            alt="{{ __('site.images.contact') }}"
            width="8478"
            height="5652"
            loading="lazy"
            decoding="async"
        >
    </picture>
    <figcaption class="image-caption contact-image-caption">{{ __('site.images.captions.contact') }}</figcaption>
</figure>

<section class="border-b border-rule" id="contact">
    <div class="section-layout mx-auto grid max-w-6xl gap-8 px-6 sm:px-8 md:grid-cols-[minmax(0,0.65fr)_minmax(0,1.35fr)] lg:px-12">
        <h2 class="section-label">{{ __('site.sections.contact') }}</h2>

        <div>
            <h3 class="max-w-3xl font-heading text-3xl font-semibold leading-tight tracking-[-0.035em] sm:text-4xl">
                {{ __('site.contact.heading') }}
            </h3>
            <p class="measure mt-5 text-base leading-7 text-label sm:text-lg">
                {{ __('site.contact.description') }}
            </p>

            <address class="mt-9 not-italic">
                <div class="flex flex-col gap-5 border-t border-rule py-5 sm:flex-row sm:items-center sm:gap-10">
                    <span class="section-label sm:w-32">{{ __('site.contact.phone_label') }}</span>
                    <a class="contact-link inline-flex items-center gap-3" href="tel:{{ preg_replace('/[^0-9+]/', '', config('site.phone')) }}">
                        <x-phosphor-phone class="h-4 w-4" aria-hidden="true" />
                        {{ config('site.phone') }}
                    </a>
                </div>
                <div class="flex flex-col gap-5 border-t border-rule py-5 sm:flex-row sm:items-center sm:gap-10">
                    <span class="section-label sm:w-32">{{ __('site.contact.email_label') }}</span>
                    <a class="contact-link inline-flex items-center gap-3" href="mailto:{{ config('site.email') }}">
                        <x-phosphor-envelope class="h-4 w-4" aria-hidden="true" />
                        {{ config('site.email') }}
                    </a>
                </div>
            </address>
        </div>
    </div>
</section>

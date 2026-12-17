<section id="services">
    <div class="section-layout mx-auto grid max-w-6xl gap-8 px-6 sm:px-8 md:grid-cols-[minmax(0,0.65fr)_minmax(0,1.35fr)] lg:px-12">
        <h2 class="section-label">{{ __('site.sections.services') }}</h2>

        <div>
            <h3 class="mb-9 font-heading text-3xl font-semibold leading-tight tracking-[-0.035em] sm:text-4xl">
                {{ __('site.services.heading') }}
            </h3>

            <ol>
                @foreach (config('site.services') as $service)
                    <li class="grid grid-cols-[2.5rem_1.5rem_minmax(0,1fr)] items-start gap-4 py-6 sm:grid-cols-[3.5rem_1.5rem_minmax(0,1fr)] sm:gap-5">
                        <x-ui.separator class="col-span-full" aria-hidden="true" />
                        <span class="font-mono text-sm text-label">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <x-dynamic-component :component="'lucide-'.$service['icon']" class="mt-1 h-4 w-4 text-ink" aria-hidden="true" />
                        <div>
                            <h4 class="font-heading text-lg font-semibold tracking-tight sm:text-xl">
                                {{ __('site.services.items.'.$service['key'].'.title') }}
                            </h4>
                            <p class="measure mt-2 text-sm leading-6 text-label sm:text-base">
                                {{ __('site.services.items.'.$service['key'].'.description') }}
                            </p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

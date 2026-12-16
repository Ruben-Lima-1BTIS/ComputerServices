<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('site.meta.description') }}">
    <meta name="theme-color" content="#FAFAFA">
    <title>{{ __('site.meta.title', ['name' => config('site.name')]) }}</title>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ __('site.meta.title', ['name' => config('site.name')]) }}">
    <meta property="og:description" content="{{ __('site.meta.description') }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:locale" content="{{ __('site.meta.locale') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ __('site.meta.title', ['name' => config('site.name')]) }}">
    <meta name="twitter:description" content="{{ __('site.meta.description') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400&family=Inter:wght@400&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    <script>
        (() => {
            const savedTheme = localStorage.getItem('verity-theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            document.documentElement.dataset.theme = savedTheme ?? (systemPrefersDark ? 'dark' : 'light');
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page font-body text-ink antialiased">
    <a class="skip-link" href="#main-content">{{ __('site.accessibility.skip_to_content') }}</a>

    <header class="border-b border-rule">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-8 gap-y-4 px-6 py-5 sm:px-8 lg:px-12">
            <a class="font-heading text-xl font-bold tracking-tight" href="{{ route('home') }}" aria-label="{{ config('site.name') }}">
                {{ config('site.name') }}
            </a>

            <nav id="site-navigation" class="site-navigation" aria-label="{{ __('site.nav.primary') }}">
                <a class="nav-link" href="#services">{{ __('site.nav.services') }}</a>
                <a class="nav-link" href="#about">{{ __('site.nav.about') }}</a>
                <a class="nav-link" href="#contact">{{ __('site.nav.contact') }}</a>
            </nav>

            <div class="flex items-center gap-3">
                <form action="{{ route('home') }}" method="GET">
                    <label class="sr-only" for="language">{{ __('site.nav.language') }}</label>
                    <select class="language-select" id="language" name="lang" data-language-switcher>
                        @foreach (config('site.languages') as $locale => $translationKey)
                            <option value="{{ $locale }}" @selected(app()->getLocale() === $locale)>
                                {{ __($translationKey) }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <button class="icon-button" type="button" data-theme-toggle aria-label="{{ __('site.nav.toggle_theme') }}" aria-pressed="false">
                    <x-phosphor-sun class="theme-icon-light h-4 w-4" aria-hidden="true" />
                    <x-phosphor-moon class="theme-icon-dark h-4 w-4" aria-hidden="true" />
                </button>

                <button class="menu-toggle md:hidden" type="button" data-menu-toggle aria-controls="site-navigation" aria-expanded="false">
                    {{ __('site.nav.menu') }}
                </button>
            </div>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="border-t border-rule">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-8 text-sm text-muted sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12">
            <p>{{ __('site.footer.rights', ['year' => now()->year, 'name' => config('site.name')]) }}</p>
            <p>{{ __('site.footer.note') }}</p>
        </div>
    </footer>

    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => config('site.name'),
            'description' => __('site.meta.description'),
            'url' => url('/'),
            'telephone' => config('site.phone'),
            'email' => config('site.email'),
        ];
    @endphp

    <script type="application/ld+json">
        @json($structuredData)
    </script>
</body>
</html>

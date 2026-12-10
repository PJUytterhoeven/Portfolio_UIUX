<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <meta name="description" content="{{ __('site.meta.description') }}">
    <link rel="alternate" hreflang="{{ $other }}" href="{{ $altUrl }}">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <a class="skip" href="#inhoud">{!! ph(__('site.nav.skip')) !!}</a>
    <header class="site-header">
        <a class="brand" href="{{ $homeUrl }}">{{ $d['name'] }}</a>
        <nav>
            <ul class="nav">
                <li><a href="{{ $homeUrl }}#projecten">{!! ph(__('site.nav.projects')) !!}</a></li>
                <li><a href="{{ $homeUrl }}#over-mij">{!! ph(__('site.nav.about')) !!}</a></li>
                <li><a href="{{ $homeUrl }}#contact">{!! ph(__('site.nav.contact')) !!}</a></li>
            </ul>
        </nav>
        <div class="lang" role="group" aria-label="{{ __('site.nav.switch_label') }}">
            {{-- Vaste volgorde: NL links, EN rechts. De actieve taal krijgt de markering. --}}
            @foreach (['nl', 'en'] as $l)
                @if ($l === $locale)
                    <span aria-current="true">{{ strtoupper($l) }}</span>
                @else
                    <a href="{{ $altUrl }}" hreflang="{{ $l }}" lang="{{ $l }}">{{ strtoupper($l) }}</a>
                @endif
            @endforeach
        </div>
    </header>

    @yield('content')

    <footer class="site-footer">
        <div class="footer-row">
            <p class="footer-me"><a class="footer-name" href="{{ $homeUrl }}">{{ $d['name'] }}</a> <span>{!! ph(__('site.footer.tagline')) !!}</span></p>
            <ul class="footer-links" aria-label="{{ __('site.footer.contact') }}">
                <li><a href="mailto:{{ $d['email'] }}">{{ $d['email'] }}</a></li>
                <li><a href="{{ $d['linkedin'] }}">LinkedIn</a></li>
                <li><a href="{{ $d['github'] }}">GitHub</a></li>
            </ul>
        </div>
        <div class="footer-bottom">
            <span>&copy; 2026 {{ $d['name'] }}</span>
            <a href="#">{!! ph(__('site.footer.top')) !!}</a>
        </div>
    </footer>
</body>
</html>

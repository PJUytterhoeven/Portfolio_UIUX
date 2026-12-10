@extends('layout')

@section('title', $card['name'] . ', ' . $d['name'])

@section('content')
@php
    $n = array_search($project['slug'], array_column($projects, 'slug')) + 1;
    $nn = array_search($next['slug'], array_column($projects, 'slug')) + 1;
    $labels = __('site.project.link_labels');
    // Galerij: enkel beelden die echt in public/img staan
    $gallery = [];
    foreach ($project['gallery'] as $gi => $img) {
        if (file_exists(public_path($img))) {
            $gallery[] = [$img, $text['gallery'][$gi] ?? ''];
        }
    }
    $steps = [];
    $steps[] = ['what', $text['what']];
    if ($text['for_whom']) $steps[] = ['for_whom', $text['for_whom']];
    if ($text['role_intro'] || count($text['role_groups'])) $steps[] = ['role', $text['role_intro']];
    if ($text['problem']) $steps[] = ['problem', $text['problem']];
    if ($text['approach']) $steps[] = ['approach', $text['approach']];
    if ($text['result']) $steps[] = ['result', $text['result']];
    if ($text['links'] || count($project['links'])) $steps[] = ['links', $text['links']];
@endphp
<main id="inhoud" class="project-page" style="--route: var(--color-route-{{ $n }})">
    {{-- Bovenaan: het project en zijn route op de rots --}}
    <section class="project-hero" aria-labelledby="project-titel">
        <div class="project-hero-text">
            <a class="back" href="{{ $homeUrl }}#projecten">{!! ph(__('site.project.back')) !!}</a>
            <span class="route-badge" aria-hidden="true">{{ $n }}</span>
            <h1 id="project-titel">{!! ph($card['name']) !!}</h1>
            <p class="project-sum">{!! ph($card['summary']) !!}</p>
            @if ($card['context'])
                <p class="project-context">{!! ph($card['context']) !!}</p>
            @endif
            <h2 class="visually-hidden">{!! ph(__('site.project.tech')) !!}</h2>
            <ul class="tech">
                @foreach ($text['tech'] as $t)
                    <li>{!! ph($t) !!}</li>
                @endforeach
            </ul>
        </div>
        <div class="project-hero-topo">
            @include('partials.topo', ['focus' => $n])
        </div>
    </section>

    {{-- Het project als route: elke stap is een bout langs het touw --}}
    <div class="project-body">
        {{-- Een screenshot die ontbreekt, tonen we niet. Een die niet laadt, krijgt een foutmelding in de plaats. --}}
        @if ($project['image'] && file_exists(public_path($project['image'])))
            <a class="shot-link zoom{{ !empty($project['phone']) ? ' shot-phone' : '' }}" href="{{ asset($project['image']) }}"><img class="shot" src="{{ asset($project['image']) }}" alt="{{ __('site.project.image_alt') }}{{ $card['name'] }}"></a>
            <p class="shot-error" role="status">{!! ph(__('site.project.image_error')) !!}</p>
        @endif

        @if (count($gallery))
            <section class="gallery" aria-labelledby="schermen-titel">
                <h2 id="schermen-titel">{!! ph(__('site.project.gallery_title')) !!}</h2>
                <div class="gallery-grid">
                    @foreach ($gallery as $g)
                        <figure>
                            <a class="zoom" href="{{ asset($g[0]) }}"><img src="{{ asset($g[0]) }}" alt="{{ $g[1] }}" loading="lazy"></a>
                            <p class="shot-error" role="status">{!! ph(__('site.project.image_error')) !!}</p>
                            <figcaption>{!! ph($g[1]) !!}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif

        <ol class="beta">
            @foreach ($steps as $step)
                <li class="beta-step beta-{{ $step[0] }}">
                    <h2>{!! ph(__('site.project.' . $step[0])) !!}</h2>
                    @if ($step[1])
                        <p>{!! ph($step[1]) !!}</p>
                    @endif
                    @if ($step[0] === 'role' && count($text['role_groups']))
                        <div class="role-groups">
                            @foreach ($text['role_groups'] as $g)
                                <div class="role-group">
                                    @if ($g['title'])
                                        <h3>{!! ph($g['title']) !!}</h3>
                                    @endif
                                    <ul>
                                        @foreach ($g['items'] as $item)
                                            <li>{!! ph($item) !!}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if ($step[0] === 'links')
                        <ul class="links">
                            @foreach ($project['links'] as $link)
                                <li><a href="{{ $link[1] }}">{!! ph($labels[$link[0]]) !!}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>

    {{-- Volgende route --}}
    <nav class="next-route" aria-label="{{ __('site.project.next') }}" style="--route: var(--color-route-{{ $nn }})">
        <a href="{{ route($locale . '.project', ['slug' => $next['slug']]) }}">
            <span class="tag-top" aria-hidden="true">
                <span class="tag-hole"></span>
                <span class="tag-num">{{ $nn }}</span>
            </span>
            <span class="next-text">
                <span class="next-label">{!! ph(__('site.project.next')) !!}</span>
                <span class="next-name">{!! ph($nextCard['name']) !!}</span>
                <span class="next-sum">{!! ph($nextCard['summary']) !!}</span>
            </span>
        </a>
    </nav>
    <a class="back back-bottom" href="{{ $homeUrl }}#projecten">{!! ph(__('site.project.back')) !!}</a>

    {{-- Screenshot op volle grootte, boven op de pagina. Statussen: laden, geladen, fout. --}}
    <dialog class="lightbox" aria-label="{{ __('site.project.zoom_label') }}" data-state="loading">
        <form method="dialog"><button class="button-ghost" autofocus>{!! ph(__('site.project.zoom_close')) !!}</button></form>
        <div class="lightbox-status lightbox-loading" role="status">
            <span class="spinner" aria-hidden="true"></span>
            <p>{!! ph(__('site.project.zoom_loading')) !!}</p>
        </div>
        <div class="lightbox-status lightbox-error" role="alert">
            <strong>{!! ph(__('site.project.zoom_error_title')) !!}</strong>
            <p>{!! ph(__('site.project.zoom_error_text')) !!}</p>
            <button type="button" class="button-ghost lightbox-retry">{!! ph(__('site.project.zoom_retry')) !!}</button>
        </div>
        <img alt="">
    </dialog>
    <script>
        (function () {
            // Een screenshot op de pagina die niet laadt: verberg hem en toon de foutmelding
            document.querySelectorAll('.shot-link img, .gallery img').forEach(function (img) {
                function broken() { (img.closest('figure') || img.closest('.shot-link')).classList.add('is-broken'); }
                if (img.complete && img.naturalWidth === 0) broken();
                img.addEventListener('error', broken);
            });

            var dlg = document.querySelector('.lightbox');
            if (!dlg || typeof dlg.showModal !== 'function') return;
            var big = dlg.querySelector('img');
            var src = '';
            function load() {
                dlg.dataset.state = 'loading';
                big.onload = function () { dlg.dataset.state = 'ready'; };
                big.onerror = function () { dlg.dataset.state = 'error'; };
                big.removeAttribute('src');
                big.src = src;
            }
            document.querySelectorAll('a.zoom').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    var small = a.querySelector('img');
                    src = a.href;
                    big.alt = small ? small.alt : '';
                    dlg.showModal();
                    load();
                });
            });
            dlg.querySelector('.lightbox-retry').addEventListener('click', load);
            // Een klik naast de knoppen, ook op de screenshot zelf, sluit de weergave
            dlg.addEventListener('click', function (e) {
                if (!e.target.closest('button')) dlg.close();
            });
        })();
    </script>
</main>
@endsection

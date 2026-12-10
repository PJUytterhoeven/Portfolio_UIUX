@extends('layout')

@section('title', __('site.meta.title'))

@section('content')
<main id="inhoud">
    {{-- Intro: precies één scherm hoog. Links wie ik ben, rechts de rots met een route per project. --}}
    <section class="intro" aria-labelledby="naam">
        <div class="intro-text">
            <h1 id="naam">{{ $d['name'] }}</h1>
            <p class="subtitle">{!! ph(__('site.intro.subtitle_1')) !!}<br>{!! ph(__('site.intro.subtitle_2')) !!}</p>
            <p class="lead">{!! ph(__('site.intro.text')) !!}</p>
            <a class="button" href="#projecten">{!! ph(__('site.intro.cta')) !!}</a>
        </div>
        <div class="intro-topo">
            @include('partials.topo')
        </div>
    </section>

    <section id="projecten" class="projects" aria-labelledby="projecten-titel">
        <h2 id="projecten-titel">{!! ph(__('site.projects.title')) !!}</h2>
        <ol class="tags">
            @foreach ($projects as $i => $p)
                @php $c = __('site.projects.items.' . $p['slug']); @endphp
                <li class="tag" style="--route: var(--color-route-{{ $i + 1 }})">
                    <a href="{{ route($locale . '.project', ['slug' => $p['slug']]) }}">
                        <span class="tag-top" aria-hidden="true">
                            <span class="tag-hole"></span>
                            <span class="tag-num">{{ $i + 1 }}</span>
                        </span>
                        <span class="tag-name">{!! ph($c['name']) !!}</span>
                        <span class="tag-sum">{!! ph($c['summary']) !!}</span>
                        <span class="tag-meta">
                            @if ($c['context'])
                                <span>{!! ph($c['context']) !!}</span>
                            @endif
                            <span>{{ $p['card_tech'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ol>
    </section>

    <section id="over-mij" class="about" aria-labelledby="over-titel">
        <div class="about-me">
            <h2 id="over-titel">{!! ph(__('site.about.title')) !!}</h2>
            <div class="about-intro">
                <img class="portrait" src="{{ asset($d['photo']) }}" alt="{{ __('site.about.photo_alt') }}" width="800" height="1000" loading="lazy">
                <p class="about-text">{!! ph(__('site.about.text')) !!}</p>
            </div>

            <h3>{!! ph(__('site.about.education_title')) !!}</h3>
            <ol class="rope" style="--rope: var(--color-route-2)">
                @foreach (__('site.about.education') as $x)
                    <li>
                        <span class="period">{{ $x['period'] }}</span>
                        <h4>{!! ph($x['title']) !!}</h4>
                        <p class="place">{{ $x['org'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="about-route">
            <h3>{!! ph(__('site.about.experience_title')) !!}</h3>
            <ol class="rope" style="--rope: var(--color-route-3)">
                @foreach (__('site.about.experience') as $x)
                    <li>
                        <span class="period">{!! ph($x['period']) !!}</span>
                        <h4>{!! ph($x['role']) !!}, {{ $x['org'] }}</h4>
                        <p class="place">{!! ph($x['place']) !!}</p>
                        @if ($x['text'])
                            <p>{!! ph($x['text']) !!}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="about-skills">
            <h3>{!! ph(__('site.about.skills_title')) !!}</h3>
            @php
                $groups = [];
                foreach ($d['skills'] as $sg) {
                    $groups[] = [$sg[1], __('site.about.skill_groups.' . $sg[0]), $sg[2]];
                }
                $groups[] = [6, __('site.about.skills_other'), explode(', ', __('site.about.skills_other_list'))];
                $groups[] = [4, __('site.about.languages_title'), explode(', ', __('site.about.languages'))];
            @endphp
            <dl class="skills">
                @foreach ($groups as $g)
                    <div class="skill-row" style="--route: var(--color-route-{{ $g[0] }})">
                        <dt>{!! ph($g[1]) !!}</dt>
                        <dd>
                            <ul class="chips">
                                @foreach ($g[2] as $item)
                                    <li>{!! ph($item) !!}</li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section id="contact" class="contact" aria-labelledby="contact-titel">
        <h2 id="contact-titel">{!! ph(__('site.contact.title')) !!}</h2>
        <dl class="contact-list">
            <div><dt>{!! ph(__('site.contact.email')) !!}</dt><dd><a href="mailto:{{ $d['email'] }}">{{ $d['email'] }}</a></dd></div>
            <div><dt>{!! ph(__('site.contact.linkedin')) !!}</dt><dd><a href="{{ $d['linkedin'] }}">{{ $d['linkedin_label'] }}</a></dd></div>
            <div><dt>{!! ph(__('site.contact.github')) !!}</dt><dd><a href="{{ $d['github'] }}">{{ $d['github_label'] }}</a></dd></div>
        </dl>
    </section>
</main>
@endsection

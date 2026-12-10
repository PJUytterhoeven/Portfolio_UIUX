{{-- 404: de pagina bestaat niet. De taal volgt de URL (/en/... is Engels), met altijd een weg terug. --}}
@php
    $locale = request()->segment(1) === 'en' ? 'en' : 'nl';
    app()->setLocale($locale);
    $other = $locale === 'nl' ? 'en' : 'nl';
    $homeUrl = route("$locale.home");
    $altUrl = route("$other.home");
    $d = config('portfolio');
@endphp
@extends('layout')

@section('title', __('site.not_found.title') . ' · ' . config('portfolio.name'))

@section('content')
<main id="inhoud" class="not-found">
    <p class="not-found-code" aria-hidden="true">404</p>
    <h1>{!! ph(__('site.not_found.heading')) !!}</h1>
    <p>{!! ph(__('site.not_found.text')) !!}</p>
    <a class="button" href="{{ $homeUrl }}">{!! ph(__('site.not_found.home')) !!}</a>
</main>
@endsection

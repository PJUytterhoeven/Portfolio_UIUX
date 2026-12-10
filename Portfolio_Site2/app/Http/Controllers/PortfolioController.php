<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        return view('home', $this->shared('home'));
    }

    public function project(string $slug): View
    {
        $projects = config('portfolio.projects');
        $index = array_search($slug, array_column($projects, 'slug'), true);
        abort_if($index === false, 404);

        $next = $projects[($index + 1) % count($projects)];

        return view('project', $this->shared('project', ['slug' => $slug]) + [
            'project' => $projects[$index],
            'card' => __("site.projects.items.$slug"),
            'text' => __("site.project.items.$slug"),
            'next' => $next,
            'nextCard' => __("site.projects.items.{$next['slug']}"),
        ]);
    }

    /**
     * Data die elke pagina nodig heeft, met de link naar dezelfde pagina in de andere taal.
     */
    private function shared(string $page, array $params = []): array
    {
        $locale = app()->getLocale();
        $other = $locale === 'nl' ? 'en' : 'nl';

        return [
            'locale' => $locale,
            'other' => $other,
            'altUrl' => route("$other.$page", $params),
            'homeUrl' => route("$locale.home"),
            'd' => config('portfolio'),
            'projects' => config('portfolio.projects'),
        ];
    }
}

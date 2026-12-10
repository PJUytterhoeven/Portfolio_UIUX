<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

/*
 * php artisan portfolio:export
 *
 * Maakt een statische versie van de site in de map dist/, voor hosting zonder PHP (Netlify).
 * Elke pagina gaat door Laravel zelf, met routes, middleware en de 404, dus de HTML is dezelfde als op de server.
 */
Artisan::command('portfolio:export {dir=dist}', function (string $dir) {
    $root = 'http://export.test';
    $out = base_path($dir);
    $kernel = app(Kernel::class);

    File::deleteDirectory($out);
    File::copyDirectory(public_path(), $out);
    // Wat niet bij de statische site hoort
    File::delete(["$out/index.php", "$out/.htaccess"]);
    File::deleteDirectory("$out/cv");

    $slugs = array_column(config('portfolio.projects'), 'slug');
    $pages = ['/' => 'index.html', '/en' => 'en/index.html'];
    foreach ($slugs as $slug) {
        $pages["/projecten/$slug"] = "projecten/$slug/index.html";
        $pages["/en/projects/$slug"] = "en/projects/$slug/index.html";
    }
    // De 404 in beide talen: Netlify toont 404.html voor een pagina die niet bestaat
    $pages['/bestaat-niet'] = '404.html';
    $pages['/en/does-not-exist'] = 'en/404.html';

    foreach ($pages as $path => $file) {
        $request = Request::create($root . $path);
        $response = $kernel->handle($request);
        $expected = str_ends_with($file, '404.html') ? 404 : 200;
        if ($response->getStatusCode() !== $expected) {
            $this->error("$path gaf status {$response->getStatusCode()} in plaats van $expected");
            return 1;
        }
        // Links worden relatief aan de root van de site, zodat ze op elk domein werken
        // De root zelf (ook met #anker of ?query erachter) wordt "/", de rest wordt "/pad"
        $html = preg_replace('#' . preg_quote($root, '#') . '(?=["\'\#?])#', '/', $response->getContent());
        $html = str_replace($root, '', $html);
        File::ensureDirectoryExists(dirname("$out/$file"));
        File::put("$out/$file", $html);
        $kernel->terminate($request, $response);
        $this->line("$path → $dir/$file");
    }

    $this->info(count($pages) . " pagina's geëxporteerd naar $dir/");
    return 0;
})->purpose('Exporteer de site als statische HTML naar dist/');

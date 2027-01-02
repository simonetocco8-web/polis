<?php

namespace App\Http\Controllers;

use App\Documents\Library;
use App\Documents\Markdown;
use App\Portal\AggregateReader;
use App\Portal\Bulletin;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

final class PortalController
{
    public const PAGES = [
        'project' => '/progetto', 'philosophy' => '/filosofia', 'nova' => '/nova',
        'method' => '/metodologia', 'simulator' => '/simulatore', 'observatory' => '/osservatorio',
        'transparency' => '/trasparenza', 'privacy' => '/privacy', 'accessibility' => '/accessibilita',
    ];

    public function __construct(private Library $library, private Markdown $markdown) {}

    public function home(AggregateReader $reader): View
    {
        return view('home', ['bulletin' => $reader->read(), 'title' => 'La prima nazione governata dall’IA']);
    }

    public function city(AggregateReader $reader): View
    {
        return view('portal.city', ['title' => 'La città di POLIS', 'bulletin' => Bulletin::demo(), 'edition' => $reader->read()]);
    }

    public function foundations(): View
    {
        return view('foundations', [
            'documents' => $this->library->documents(),
            'parameters' => [
                'Cittadini' => '100.000', 'Imprese' => '5.000', 'PIL iniziale' => '€3 mld',
                'PIL pro capite' => '€30.000', 'Orizzonte sperimentale' => '50 anni',
                'Scenari di governo' => '6', 'Articoli costituzionali' => '71',
            ],
            'timeline' => [
                'Ideazione' => 'Completata',
                'Fondamenti filosofici' => 'Completati',
                'Documento fondativo' => 'Pubblicato',
                'Costituzione' => 'Pubblicata',
                'Portale pubblico' => 'Operativo',
                'Protocollo scientifico Methodos' => 'Pubblicato · preliminare',
                'Popolazione sintetica Demos' => 'Snapshot iniziale pubblicato',
                'Nucleo economico Oikonomia' => 'Prova tecnica pubblicata',
                'Governo artificiale operativo' => 'Da realizzare',
                'Risultati sperimentali' => 'Non ancora disponibili',
            ],
        ]);
    }

    public function page(Request $request): View
    {
        $name = $request->route()->getName();
        $page = __('pages.'.$name);
        $path = config('polis.content').'/editorial/'.app()->getLocale().'/'.$name.'.md';

        return view('editorial', [
            'title' => __('ui.nav.'.$name),
            'description' => $page,
            'page' => $name,
            'html' => $this->markdown->render(File::get($path))['html'],
        ]);
    }

    public function journal(): View
    {
        return view('journal', ['title' => __('ui.nav.journal'), 'description' => __('pages.journal'), 'entries' => $this->entries()]);
    }

    public function journalEntry(string $slug): View
    {
        $entry = $this->entries()[$slug] ?? null;
        abort_unless($entry, 404);
        $path = config('polis.content').'/journal/'.app()->getLocale().'/'.$slug.'.md';

        return view('editorial', [
            'title' => $entry['title'],
            'description' => $entry['description'],
            'entry' => $entry,
            'html' => $this->markdown->render(File::get($path))['html'],
        ]);
    }

    public function sitemap(): Response
    {
        $paths = ['/', '/costituzione', '/biblioteca', '/diario', route('method.scenarios', [], false), route('method.indicators', [], false), route('method.index', [], false), ...array_values(self::PAGES)];
        foreach (['foundations', 'city', 'story', 'bulletin', 'research', 'press', 'credit'] as $name) {
            $paths[] = route($name, [], false);
        }
        $paths[] = route('nova.economy', [], false);
        $paths[] = route('nova.stability', [], false);
        $paths[] = route('nova.institutions', [], false);
        $paths[] = route('research.experiments', [], false);
        foreach (array_keys(ExperimentumController::PAGES) as $section) {
            $paths[] = route('research.experiments.section', $section, false);
        }
        $paths[] = route('nova.theoria', [], false);
        foreach (array_keys(TheoriaController::PAGES) as $section) {
            $paths[] = route('nova.theoria.section', $section, false);
        }
        $paths[] = route('nova.governor', [], false);
        foreach (array_keys(GovernorController::SECTIONS) as $section) {
            $paths[] = route('nova.governor.section', $section, false);
        }
        foreach (array_keys(InstitutionController::SECTIONS) as $section) {
            $paths[] = route('nova.institutions.section', $section, false);
        }
        foreach (array_keys(EconomyController::PAGES) as $section) {
            if ($section !== 'sintesi') {
                $paths[] = route('nova.economy.section', $section, false);
            }
        }
        foreach (array_keys(AtlasController::PAGES) as $section) {
            $paths[] = route('nova.atlas', $section, false);
        }
        foreach ($this->library->documents() as $id => $document) {
            $paths[] = route('library.show', $id, false);
            foreach (array_keys($document['versions']) as $version) {
                $paths[] = route('library.version', [$id, $version], false);
                if ($id === 'costituzione') {
                    $paths[] = route('constitution.version', $version, false);
                    foreach (array_keys($this->library->read($id, $version)['articles']) as $number) {
                        $paths[] = route('constitution.article.version', [$version, $number], false);
                    }
                }
            }
        }
        foreach (array_keys($this->entries()) as $slug) {
            $paths[] = route('journal.show', $slug, false);
        }
        $base = rtrim(config('app.url'), '/');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($paths as $path) {
            $xml .= '<url><loc>'.htmlspecialchars($base.$path, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc></url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $robots = "User-agent: *\n";
        $robots .= config('polis.indexable')
            ? "Allow: /\nSitemap: ".rtrim(config('app.url'), '/')."/sitemap.xml\n"
            : "Disallow: /\n";

        return response($robots, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function entries(): array
    {
        return File::json(config('polis.content').'/metadata/journal.json')[app()->getLocale()] ?? [];
    }
}

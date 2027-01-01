<?php

use App\Http\Controllers\AtlasController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\EconomyController;
use App\Http\Controllers\ExperimentumController;
use App\Http\Controllers\GovernorController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MethodController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\StabilityController;
use App\Http\Controllers\TheoriaController;
use Illuminate\Support\Facades\Route;

Route::pattern('documento', '[a-z][a-z0-9-]*');
Route::pattern('slug', '[a-z][a-z0-9-]*');
Route::pattern('versione', '[0-9]+\.[0-9]+(?:\.[0-9]+)?');
Route::pattern('numero', '[1-9][0-9]{0,5}');

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/fondamenti', [PortalController::class, 'foundations'])->name('foundations');
Route::get('/citta', [PortalController::class, 'city'])->name('city');
Route::get('/bollettino', [BulletinController::class, 'show'])->name('bulletin');
Route::get('/bollettino/{edition}.csv', [BulletinController::class, 'download'])->where('edition', 'demo|[0-9]{14}')->name('bulletin.csv');
Route::view('/storie/crisi-del-credito', 'portal.story', ['title' => 'La crisi del credito'])->name('story');
Route::view('/storie/credito-di-emergenza', 'portal.credit', ['title' => 'Il costo del credito di emergenza'])->name('credit');
Route::view('/gioca', 'portal.quiz', ['title' => 'Leggi gli indizi'])->name('quiz');
Route::view('/ricerca', 'portal.research', ['title' => 'Archivio scientifico'])->name('research');
Route::view('/stampa', 'portal.press', ['title' => 'POLIS in breve'])->name('press');
foreach (PortalController::PAGES as $name => $path) {
    Route::get($path, [PortalController::class, 'page'])->name($name);
}
Route::get('/metodologia/scenari', MethodController::class)->name('method.scenarios');
Route::get('/metodologia/indicatori', MethodController::class)->name('method.indicators');
Route::get('/metodologia/polis-index', MethodController::class)->name('method.index');
Route::get('/nova/statistiche.{format}', [AtlasController::class, 'download'])->where('format', 'csv|json')->name('nova.statistics');
Route::get('/nova/economia', [EconomyController::class, 'show'])->name('nova.economy');
Route::get('/nova/economia/statistiche.{format}', [EconomyController::class, 'download'])->where('format', 'csv|json')->name('nova.economy.export');
Route::get('/nova/economia/stabilita', [StabilityController::class, 'show'])->name('nova.stability');
Route::get('/nova/economia/stabilita/statistiche.{format}', [StabilityController::class, 'download'])->where('format', 'csv|json')->name('nova.stability.export');
Route::get('/nova/economia/{section}', [EconomyController::class, 'show'])->name('nova.economy.section');
Route::get('/nova/istituzioni', [InstitutionController::class, 'show'])->name('nova.institutions');
Route::get('/nova/istituzioni/statistiche.{format}', [InstitutionController::class, 'download'])->where('format', 'csv|json|sha256')->name('nova.institutions.export');
Route::get('/nova/istituzioni/{section}', [InstitutionController::class, 'show'])->name('nova.institutions.section');
Route::get('/nova/governo', [GovernorController::class, 'show'])->name('nova.governor');
Route::get('/nova/governo/statistiche.{format}', [GovernorController::class, 'download'])->where('format', 'json|sha256')->name('nova.governor.export');
Route::get('/nova/governo/{section}', [GovernorController::class, 'show'])->name('nova.governor.section');
Route::get('/nova/osservatorio', [TheoriaController::class, 'show'])->name('nova.theoria');
Route::get('/nova/osservatorio/statistiche.{format}', [TheoriaController::class, 'download'])->where('format', 'json|csv|sha256')->name('nova.theoria.export');
Route::get('/nova/osservatorio/{section}', [TheoriaController::class, 'show'])->name('nova.theoria.section');
Route::get('/nova/{section}', [AtlasController::class, 'show'])->name('nova.atlas');
Route::get('/costituzione', [LibraryController::class, 'constitution'])->name('constitution');
Route::get('/costituzione/articolo/{numero}', [LibraryController::class, 'article'])->name('constitution.article');
Route::get('/costituzione/versione/{versione}', [LibraryController::class, 'constitution'])->name('constitution.version');
Route::get('/costituzione/versione/{versione}/articolo/{numero}', [LibraryController::class, 'versionedArticle'])->name('constitution.article.version');
Route::get('/biblioteca', [LibraryController::class, 'index'])->name('library');
Route::get('/biblioteca/{documento}', [LibraryController::class, 'show'])->name('library.show');
Route::get('/biblioteca/{documento}/{versione}', [LibraryController::class, 'show'])->name('library.version');
Route::get('/biblioteca/{documento}/{versione}/markdown', [LibraryController::class, 'download'])->name('library.download');
Route::get('/diario', [PortalController::class, 'journal'])->name('journal');
Route::get('/diario/{slug}', [PortalController::class, 'journalEntry'])->name('journal.show');
Route::get('/sitemap.xml', [PortalController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PortalController::class, 'robots'])->name('robots');

Route::get('/ricerca/esperimenti', [ExperimentumController::class, 'show'])->name('research.experiments');
Route::get('/ricerca/esperimenti/statistiche.{format}', [ExperimentumController::class, 'download'])->where('format', 'json|csv|sha256')->name('research.experiments.export');
Route::get('/ricerca/esperimenti/{section}', [ExperimentumController::class, 'show'])->name('research.experiments.section');

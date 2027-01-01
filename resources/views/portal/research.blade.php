@extends('layout', ['discovery' => true])
@section('content')
<div class="explore">
    <header class="portal-head">
        <p class="kicker">POLIS Research / Università, ricerca e giornalismo</p>
        <h1>{{ $title }}</h1>
        <p>Quali scelte di governo migliorano la vita a Nova? Per studiarlo, POLIS separa chi propone le politiche, il motore che ne simula gli effetti e chi valuta i risultati.</p>
    </header>
    <nav class="portal-actions" aria-label="Sezioni scientifiche">
        <a href="#esperimenti">Esperimenti</a><a href="#metodo">Metodo e fonti</a><a href="#dataset">Dataset</a><a href="#citazione">Come citare</a><a href="{{ route('press') }}">Sala stampa</a>
    </nav>
    <section id="esperimenti">
        <h2>Esperimenti e risultati</h2>
        <div class="pair">
            <article class="paper mint">
                <p class="kicker">Experimentum / Pilota 001 · v0.8.0</p>
                <h3>Prova tecnica riprodotta</h3>
                <p>Tre repliche di sei mesi. Ripartendo dai salvataggi si ottengono le stesse serie e gli stessi stati finali. La verifica riguarda la ripetibilità del calcolo.</p>
                <div class="portal-actions">
                    @foreach(['protocolli' => 'Protocollo', 'repliche' => 'Repliche', 'risultati' => 'Risultati tecnici'] as $slug => $label)
                        <a href="{{ route('research.experiments.section', $slug) }}">{{ $label }}</a>
                    @endforeach
                </div>
            </article>
            <article class="paper">
                <p class="kicker">Confronto fra governi / NOT_READY</p>
                <h3>Risultati sperimentali verificati</h3>
                <p>Nessun risultato comparativo verificato. Il pilota osserva un solo percorso tecnico. Mancano uno scenario democratico completo, una calibrazione indipendente e una stima della potenza statistica.</p>
                <a href="{{ route('research.experiments.section', 'confronti') }}">Criteri di ammissibilità →</a>
            </article>
        </div>
        <p><strong>Dati dimostrativi.</strong> La <a href="{{ route('story') }}">storia della crisi</a>, i <a href="{{ route('credit') }}">48 confronti sul credito</a> e la città illustrata derivano dal prototipo W06. Il <a href="{{ route('bulletin') }}">bollettino</a> indica se mostra questi esempi o una raccolta di aggregati verificata. Nessuna di queste pagine convalida un esperimento.</p>
    </section>
    <section id="metodo">
        <h2>Metodo, ipotesi e limiti</h2>
        <p>Il protocollo preliminare Methodos definisce sei scenari di governo. Per isolare l’effetto di una scelta si devono confrontare condizioni iniziali e shock equivalenti. Una violazione grave dei diritti sospende il punteggio complessivo.</p>
        <div class="portal-actions">
            <a href="{{ route('method') }}">Metodologia</a><a href="{{ route('method.scenarios') }}">Scenari</a>
            <a href="{{ route('method.indicators') }}">Indicatori</a><a href="{{ route('method.index') }}">POLIS Index</a>
        </div>
        <div class="pair">
            <article class="paper">
                <h3>Fonti statistiche acquisite</h3>
                <p>Demos usa due serie Eurostat UE-27 del 2022 per età, sesso e mortalità. Il confronto del 2023 riguarda la struttura demografica. I residenti sono sintetici.</p>
                <div class="portal-actions">
                    @foreach(['demo_pjan', 'demo_mlifetable'] as $code)
                        <a href="https://ec.europa.eu/eurostat/databrowser/view/{{ $code }}/default/table?lang=it">{{ $code }}</a>
                    @endforeach
                    <a href="{{ route('nova.atlas', 'generazione') }}">Generazione e fonti</a>
                </div>
            </article>
            <article class="paper">
                <h3>Ipotesi da verificare</h3>
                <p>Fertilità, migrazioni e relazioni tra salute, istruzione e lavoro dipendono da ipotesi. L’economia del pilota non è calibrata. Le serie simulate non consentono previsioni su famiglie reali.</p>
                <a href="{{ route('nova.stability') }}">Esamina le prove di stabilità →</a>
            </article>
        </div>
    </section>
    <section id="dataset">
        <h2>Dataset scaricabili</h2>
        <p>I fascicoli pubblicati mantengono le verifiche di integrità originali. Dove disponibile, confronta il digest SHA-256 con quello del JSON originale. Il CSV è una trasformazione del dataset.</p>
        @foreach([
            ['Experimentum · Pilota tecnico', 'research.experiments', 'research.experiments.export', ['json','csv','sha256']],
            ['Demos · Popolazione sintetica', 'nova.atlas', 'nova.statistics', ['json','csv']],
            ['Oikonomia · Economia', 'nova.economy', 'nova.economy.export', ['json','csv']],
            ['Stabilitas · Stabilità', 'nova.stability', 'nova.stability.export', ['json','csv']],
            ['Nomos · Istituzioni', 'nova.institutions', 'nova.institutions.export', ['json','csv','sha256']],
            ['Archon · Governo', 'nova.governor', 'nova.governor.export', ['json','sha256']],
            ['Theoria · Osservatorio', 'nova.theoria', 'nova.theoria.export', ['json','csv','sha256']],
        ] as [$name, $page, $export, $formats])
            <div class="portal-row dataset">
                <a href="{{ route($page, $page === 'nova.atlas' ? 'popolazione' : []) }}">{{ $name }}</a>
                <div class="portal-actions">
                    @foreach($formats as $format)
                        <a href="{{ route($export, $format) }}" aria-label="{{ strtoupper($format) }} · {{ $name }}">{{ strtoupper($format) }}</a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
    <section id="citazione" class="paper mint">
        <h2>Come citare un dataset</h2>
        <p>Indica progetto, fascicolo, identificativo, versione, indirizzo e data di consultazione. Specifica il formato, conserva il checksum del JSON e descrivi eventuali filtri o trasformazioni.</p>
        <blockquote>POLIS AI. <em>Experimentum, pilota tecnico 001</em>. Release v0.8.0, schema experimentum-1.0, dataset JSON. https://polis.simonetocco.it/ricerca/esperimenti/statistiche.json (consultato il [data]).</blockquote>
        <p>Per un articolo, distingui sempre una replica tecnica da una misura dell’efficacia di governo.</p>
        <div class="portal-actions no-print">
            <a href="/experimentum-pilot-001.bib" download>Scarica citazione BibTeX ↓</a>
            <button class="pill" data-action="print" hidden>Stampa indice</button>
        </div>
    </section>
</div>
@endsection

@extends('layout', ['discovery' => true])
@section('content')
<div class="explore">
    <section class="welcome" data-scene>
        <div class="welcome-copy">
            <p class="kicker">POLIS · Un esperimento di governo</p>
            <h1 itemprop="name">La prima nazione <em>governata dall’IA</em></h1>
            <p itemprop="description">È l’idea alla base di POLIS. A Nova, una repubblica simulata, vogliamo scoprire se un’intelligenza artificiale può governare nell’interesse di tutti.</p>
            <dl class="census">
                <div><dt>Abitanti iniziali</dt><dd>100.000</dd></div>
                <div><dt>Imprese</dt><dd>5.000</dd></div>
                <div><dt>PIL iniziale</dt><dd>3 mld €</dd></div>
            </dl>
            <div class="portal-actions">
                <a class="pill" href="{{ route('city') }}">Esplora la città @include('partials.arrow')</a>
                <a href="#origini">Le origini di POLIS</a>
            </div>
        </div>
        <div class="horizon">
            <x-portal.coast />
            <x-portal.light />
        </div>
    </section>
    <x-portal.trends :bulletin="$bulletin" />
    <section id="origini" class="paper mint">
        <p class="kicker">Le origini di POLIS · Platone, Repubblica, libri III–V</p>
        <h2>Può un’IA essere il filosofo-re?</h2>
        <div class="pair">
            <div><h3>L’utopia di Platone</h3><p>Chi governa dovrebbe cercare il bene comune. Per impedire favoritismi, Platone immaginava che i custodi della città vivessero senza una famiglia privata e con limiti severi alla proprietà personale.</p></div>
            <div><h3>La domanda di POLIS</h3><p>Un’IA non ha figli da favorire o ricchezze da difendere. Può però ereditare i pregiudizi di chi la progetta. A Nova vogliamo vedere chi guadagna e chi perde quando cambia una regola.</p></div>
        </div>
        <a href="{{ route('foundations') }}">Dal pensiero di Platone al progetto →</a>
    </section>
    <section aria-label="Bollettino in breve">
        <div class="portal-row">
            <strong>Pareri IA convalidati · {{ $bulletin->opinions() }}</strong>
            <a class="pill" href="{{ route('bulletin') }}">Leggi il bollettino @include('partials.arrow')</a>
        </div>
    </section>
    <section>
        <h2>Da dove vuoi iniziare?</h2>
        <div class="paths">
            <x-portal.path label="01 / Storia" title="La crisi del credito" :url="route('story')" action="Segui la storia">Se il reddito mediano scende a zero, come possiamo misurare la povertà?</x-portal.path>
            <x-portal.path label="02 / Progetto" title="POLIS in breve" :url="route('press')" action="Apri la sala stampa">Come nasce Nova, cosa abbiamo già provato e cosa faremo dopo.</x-portal.path>
            <x-portal.path label="03 / Fonti" title="Dentro il modello" :url="route('research')" action="Apri l’archivio">Scopri quali dati provengono da Eurostat, quali sono ipotesi e come ripetere una prova tecnica.</x-portal.path>
        </div>
    </section>
    <section class="paper">
        <p class="kicker">Curiosità da Nova</p>
        <h2>Lo sapevi?</h2>
        <details>
            <summary>Da dove vengono i 100.000 abitanti della Repubblica?</summary>
            <p>Il modello Demos genera residenti immaginari a partire dalla distribuzione per età e sesso dell’Unione europea. Puoi confrontare le generazioni nella <a href="{{ route('nova.atlas', 'demografia') }}">piramide demografica</a>.</p>
        </details>
        <details>
            <summary>Il PIL per abitante è quanto guadagna una persona?</summary>
            <p>È il valore della produzione diviso per il numero di abitanti. Due società con lo stesso PIL per abitante possono distribuire il reddito in modi molto diversi. <a href="{{ route('method.indicators') }}">Esplora gli altri indicatori</a>.</p>
        </details>
    </section>

</div>
@endsection

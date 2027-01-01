@extends('layout', ['discovery' => true])
@section('content')
<div class="explore">
    <section class="welcome" data-scene>
        <div class="welcome-copy">
            <p class="kicker">Esperimento di simulazione sociale</p>
            <h1 itemprop="name">Una nazione<br> immaginaria.<br> <em>Domande reali.</em></h1>
            <p itemprop="description">Come cambia la vita delle famiglie durante una crisi? Esplora Nova, la repubblica immaginaria di POLIS, e scopri quando l’intelligenza artificiale può dare un parere.</p>
            <div class="portal-actions">
                <a class="pill" href="{{ route('city') }}">Esplora la città @include('partials.arrow')</a>
                <a href="{{ route('research') }}">Metodo e dati</a>
            </div>
        </div>
        <div class="horizon">
            <x-portal.coast />
            <x-portal.light />
        </div>
    </section>
    <p class="caption">Nova sul mare · Paesaggio di fantasia</p>
    <section aria-label="Bollettino in breve">
        <div class="portal-row">
            <x-portal.status :bulletin="$bulletin" />
            <a class="pill" href="{{ route('bulletin') }}">Leggi il bollettino @include('partials.arrow')</a>
        </div>
        <dl class="highlights">
            <div><dt>Tempo simulato · M{{ $bulletin->latest()['month'] }}</dt><dd>{{ $bulletin->latest()['month'] / 12 }} {{ $bulletin->latest()['month'] === 12 ? 'anno' : 'anni' }}</dd></div>
            <div><dt>Cicli di 12 mesi</dt><dd>{{ count($bulletin->cycles) }}</dd></div>
            <div><dt>Pareri AI convalidati</dt><dd>{{ $bulletin->opinions() }}</dd></div>
        </dl>
    </section>
    <section>
        <h2>Da dove vuoi iniziare?</h2>
        <div class="paths">
            <x-portal.path label="01 / Storia" title="La crisi del credito" :url="route('story')" action="Segui la storia">Se il reddito mediano scende a zero, come possiamo misurare la povertà?</x-portal.path>
            <x-portal.path label="02 / Sfida" title="E tu cosa dedurresti?" :url="route('quiz')" action="Mettiti alla prova">Tre indizi per capire che cosa ci racconta una statistica e quando conviene sospendere il giudizio.</x-portal.path>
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
    <aside class="portal-row origin">
        <div><p class="kicker">Le origini di POLIS AI</p><h2>Il filosofo-re artificiale.</h2></div>
        <a href="{{ route('foundations') }}">Dal pensiero di Platone al progetto @include('partials.arrow')</a>
    </aside>
</div>
@endsection

@extends('layout', ['discovery' => true])
@section('content')
<div class="explore">
    <header class="portal-head">
        <p class="kicker">Sala stampa</p><h1>{{ $title }}</h1>
        <p>POLIS AI è un progetto indipendente che studia il governo algoritmico in una repubblica immaginaria. La popolazione di Nova è sintetica. Nessuna scelta di chi visita il sito entra nella simulazione.</p>
    </header>
    <div class="pair">
        <article class="paper mint">
            <h2>Che cosa sappiamo?</h2>
            <p>Il pilota tecnico Experimentum ha riprodotto tre repliche di sei mesi. Un secondo calcolo a partire dagli stessi salvataggi ha restituito gli stessi risultati.</p>
            <a href="{{ route('research.experiments') }}">Leggi il fascicolo del pilota →</a>
        </article>
        <article class="paper">
            <h2>Che cosa resta aperto?</h2>
            <p>Il pilota non confronta governi. Le storie e gli esempi W06 sono dimostrativi. Non indicano se un governo artificiale riduca la povertà o gestisca meglio una crisi.</p>
            <a href="{{ route('research') }}#metodo">Verifica fonti e ipotesi →</a>
        </article>
    </div>
    <p>Quando riporti un numero, indica il mese simulato, l’unità di misura e la versione del dataset. Un valore mancante non equivale a zero.</p>
    <div class="portal-actions">
        <a href="{{ route('research') }}#citazione">Istruzioni per la citazione</a>
        <a href="{{ route('journal') }}">Diario del progetto</a>
        <button class="pill no-print" data-action="print" hidden>Stampa scheda</button>
    </div>
</div>
@endsection

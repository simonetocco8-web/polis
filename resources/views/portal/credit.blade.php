@extends('layout', ['discovery' => true])
@section('content')
<div class="explore">
    <p class="kicker">Storie / Dati dimostrativi W06 · Esercizio indipendente</p>
    <h1>{{ $title }}</h1>
    <p>Che cosa cambia se il credito ordinario resta bloccato per sei mesi dopo la fine dell’aiuto? Per ciascun campione osserviamo gli stessi 12 casi con crisi di 12 e 18 mesi. I 48 confronti non sono repliche indipendenti.</p>
    <div data-credit hidden class="paper">
        <div class="portal-row">
            <label>Campione<select name="sample"><option>G7-002</option><option>G7-003</option></select></label>
            <label>Durata della crisi<select name="duration"><option value="12">12 mesi</option><option value="18">18 mesi</option></select></label>
            <label>Periodo<select name="period"><option value="-1">Tutti i 24 mesi</option><option value="0">Mesi 1–12</option><option value="1">Mesi 13–18</option><option value="2">Mesi 19–24</option></select></label>
            <label>Esito a 24 mesi<select name="outcome"><option value="">Tutti</option><option value="INSUFFICIENT_EVIDENCE">Incompleto</option><option value="NATIVE_VETO">Veto</option></select></label>
        </div>
        <h2 aria-live="polite"></h2>
        <p>Le differenze indicano proposta meno controllo. Bisogni e carenze di servizi si sommano nel periodo, il debito si misura alla fine. Un valore negativo indica una riduzione.</p>
        <h3>Bisogni insoddisfatti per caso</h3>
        <p>La linea centrale indica zero. Le barre verso sinistra mostrano una riduzione, quelle verso destra un aumento. La scala varia con i filtri.</p>
        <div data-bars aria-hidden="true"></div>
        <div class="overflow-table" role="region" aria-label="Confronti" tabindex="0">
            <table>
                <caption>Differenze per caso · UM indica le unità monetarie simulate</caption>
                <thead><tr><th>Caso</th><th>Esito</th><th>Valori mancanti</th><th>Δ bisogni insoddisfatti</th><th>Δ carenze di servizi (UM)</th><th>Δ debito (UM)</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
        <p>Ogni valore mancante corrisponde a un mese con povertà relativa indefinita in uno dei due scenari. Il veto è una regola del modello. Il CSV riporta gli importi in centesimi.</p>
        <button class="pill no-print" type="button" data-export>Scarica selezione CSV ↓</button>
    </div>
    <p data-loading>Per i filtri locali serve JavaScript. Tutti i casi sono disponibili nel file JSON.</p>
    <div class="portal-actions">
        <a href="/credit-demo-w06.json" data-cases download>Scarica i 48 confronti dimostrativi in JSON ↓</a>
        <a href="{{ route('research') }}">Archivio scientifico →</a>
    </div>
</div>
@endsection

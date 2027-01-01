@extends('layout', ['discovery' => true])
@section('content')
@use('App\Portal\Bulletin')
<div class="explore" data-scene data-cycles>
    <p class="kicker">Atlante illustrato / Dati dimostrativi W06</p>
    <div class="portal-row"><h1>{{ $title }}</h1><x-portal.cycles :cycles="$bulletin->cycles" /></div>
    <p>Scegli un edificio e confronta tre anni di vita a Nova. M indica il mese simulato. I conti riguardano tutta la nazione.</p>
    <x-portal.light />
    <div class="city-grid">
        <x-portal.island />
        <div class="places" aria-live="polite">
            <section id="tesoro" data-place>
                <p class="kicker">Tesoro</p><h2>Quanto resta in cassa?</h2>
                @foreach($bulletin->cycles as $row)
                    <p data-month="m{{ $row['month'] }}"><strong>M{{ $row['month'] }} · {{ Bulletin::money($row['cash_cent']) }}</strong>
                    {{ $row['cash_cent'] === 0 ? 'La cassa è esaurita. Questa cifra da sola basta per dichiarare fallito lo Stato? Servono anche le scadenze dei pagamenti e le entrate previste.' : 'Le uscite superano le entrate, ma a fine ciclo c’è ancora denaro in cassa.' }}</p>
                @endforeach
                <a class="pill" href="#bilancio">Scopri i conti ↓</a>
            </section>
            <section id="osservatorio" data-place>
                <p class="kicker">Osservatorio</p><h2>Una misura che manca</h2>
                @foreach($bulletin->cycles as $row)
                    <p data-month="m{{ $row['month'] }}"><strong>M{{ $row['month']+1 }} – M{{ $row['month']+6 }}</strong>Per sei mesi della previsione il reddito mediano è zero. Che cosa sappiamo sulla povertà?</p>
                @endforeach
                <a class="pill" href="{{ route('story') }}">Segui la storia →</a>
            </section>
            <section id="municipio" data-place>
                <p class="kicker">Municipio</p><h2>Perché fermarsi?</h2>
                <p>Nei tre cicli dimostrativi, le lacune nei dati bloccano la richiesta di un parere all’AI. Tu come leggeresti questi numeri?</p>
                <a class="pill" href="{{ route('quiz') }}">Prova il quiz →</a>
            </section>
            <section id="redazione" data-place>
                <p class="kicker">Redazione</p><h2>Le notizie di Nova</h2>
                @foreach($bulletin->cycles as $row)
                    <p data-month="m{{ $row['month'] }}"><strong>Anno {{ $row['month']/12 }}</strong>Il disavanzo è di {{ Bulletin::money(-$row['balance_cent']) }}. Per capire che cosa l’ha causato servirebbe confrontare più scenari.</p>
                @endforeach
                <a class="pill" href="{{ route('press') }}">Sala stampa →</a>
            </section>
        </div>
    </div>
    <section id="bilancio">
        <h2>Chi paga il disavanzo?</h2>
        <p>Quando le uscite superano le entrate, lo Stato può usare le riserve di cassa e prendere denaro in prestito. Qui i conti sono in unità monetarie simulate (UM).</p>
        <div aria-live="polite">
            @foreach($bulletin->cycles as $index => $row)
                <section id="m{{ $row['month'] }}" data-cycle>
                    <h3>M{{ $row['month']-11 }} – M{{ $row['month'] }}</h3>
                    <x-portal.metrics :row="$row" />
                    @if($index)
                        <p>Per coprire il disavanzo Nova usa {{ Bulletin::money($bulletin->cycles[$index-1]['cash_cent'] - $row['cash_cent']) }} di riserve e contrae {{ Bulletin::money($row['debt_cent'] - $bulletin->cycles[$index-1]['debt_cent']) }} di nuovo debito.</p>
                    @else
                        <p>Per ricostruire la copertura servono i valori di apertura a M108, fuori da questa serie.</p>
                    @endif
                </section>
            @endforeach
        </div>
        <a href="{{ route('bulletin.csv', 'demo') }}">Scarica i tre cicli dimostrativi in CSV ↓</a>
    </section>
</div>
@endsection

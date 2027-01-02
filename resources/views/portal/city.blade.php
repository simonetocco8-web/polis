@extends('layout', ['discovery' => true])
@section('content')
@use('App\Portal\Bulletin')
<div class="explore" data-scene data-cycles>
    <p class="kicker">Atlante illustrato / Dati dimostrativi W06 · Schede degli enti</p>
    <div class="portal-row"><h1>{{ $title }}</h1><x-portal.cycles :cycles="$bulletin->cycles" /></div>
    <p>Tocca un edificio per conoscere il suo compito. Seleziona un anno per seguire l’esempio. M indica il mese simulato. I conti riguardano tutta la nazione.</p>
    <x-portal.light />
    <div class="city-grid">
        <x-portal.island />
        <div class="places" aria-live="polite">
            <section id="tesoro" data-place>
                <p class="kicker">Tesoro</p><h2>Quanto resta in cassa?</h2><p>Il Tesoro segue le entrate e le spese dello Stato. Controlla se le riserve bastano a pagare i servizi e quanto occorre prendere in prestito.</p>
                @foreach($bulletin->cycles as $row)
                    <p data-month="m{{ $row['month'] }}"><strong>M{{ $row['month'] }} · {{ Bulletin::money($row['cash_cent']) }}</strong>
                    {{ $row['cash_cent'] === 0 ? 'La cassa è esaurita. Questa cifra da sola basta per dichiarare fallito lo Stato? Servono anche le scadenze dei pagamenti e le entrate previste.' : 'Le uscite superano le entrate, ma a fine ciclo c’è ancora denaro in cassa.' }}</p>
                @endforeach
                <a class="pill" href="#bilancio">Scopri i conti ↓</a>
            </section>
            <section id="osservatorio" data-place>
                <p class="kicker">Osservatorio</p><h2>Come si misura il benessere?</h2><p>L’Osservatorio misura come vivono gli abitanti. Confronta gli anni e segnala quando mancano dati per valutare una decisione.</p>
                @foreach($bulletin->cycles as $row)
                    <p data-month="m{{ $row['month'] }}"><strong>M{{ $row['month']+1 }} – M{{ $row['month']+6 }}</strong>Per sei mesi della previsione il reddito mediano è zero. Che cosa sappiamo sulla povertà?</p>
                @endforeach
                <a class="pill" href="{{ route('story') }}">Segui la storia →</a>
            </section>
            <section id="municipio" data-place>
                <p class="kicker">Municipio</p><h2>Chi organizza i servizi?</h2><p>Il Municipio è il punto di contatto tra cittadini e amministrazione. Raccoglie i bisogni dei quartieri e organizza i servizi locali.</p>
                <a class="pill" href="{{ route('nova.institutions') }}">Le istituzioni di Nova →</a>
            </section>
            <section id="redazione" data-place>
                <p class="kicker">Redazione</p><h2>Le notizie di Nova</h2><p>La Redazione rende pubblici i conti e le decisioni. Spiega ai cittadini che cosa è cambiato e quali domande restano aperte.</p>
                @foreach($bulletin->cycles as $row)
                    <p data-month="m{{ $row['month'] }}"><strong>Anno {{ $row['month']/12 }}</strong>Il disavanzo è di {{ Bulletin::money(-$row['balance_cent']) }}. Per capire che cosa l’ha causato servirebbe confrontare più scenari.</p>
                @endforeach
                <a class="pill" href="{{ route('press') }}">Sala stampa →</a>
            </section>
        </div>
    </div>
    <x-portal.trends :bulletin="$edition" />
    <section id="bilancio">
        <p class="kicker">Esempio W06 · Conti della mappa</p>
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

@extends('layout', ['discovery' => true])
@section('content')
@php($cycles = App\Portal\Bulletin::demo()->cycles)
<div class="explore" data-cycles>
    <p class="kicker">Storie / Dati dimostrativi W06</p>
    <h1>{{ $title }}</h1>
    <p class="standfirst">Immagina cinque famiglie con redditi di 0, 0, 0, 800 e 1.200 unità. Il valore centrale, la mediana, è zero. Quante famiglie vivono in povertà?</p>
    <p>In questo esempio la soglia di povertà relativa dipende dal reddito mediano. Quando la mediana è zero il modello lascia la misura indefinita. Scrivere «0%» farebbe pensare che nessuna famiglia sia povera.</p>
    <article class="paper">
        <h2>Sei mesi senza una misura</h2>
        <p>Scegli il mese di partenza. Ogni previsione copre i 24 mesi successivi. La croce indica un valore mancante.</p>
        <x-portal.cycles :cycles="$cycles" />
        <div aria-live="polite">
            @foreach($cycles as $row)
                <section id="m{{ $row['month'] }}" data-cycle>
                    <h3>Previsione da M{{ $row['month'] }}</h3>
                    @foreach(['Controllo senza aiuto', 'Proposta credit50'] as $branch)
                        <p>{{ $branch }} · 6 mesi su 24 senza misura</p>
                        <div class="months" data-branch="{{ $loop->first ? 'control' : 'credit50' }}" data-start="{{ $row['month'] }}">
                            @for($i = 1; $i <= 24; $i++)
                                <span @class(['gap' => $i <= 6])>{{ $i <= 6 ? '× ' : '' }}{{ $row['month']+$i }}</span>
                            @endfor
                        </div>
                    @endforeach
                </section>
            @endforeach
        </div>
        <p>Le lacune compaiono anche senza aiuto. Da sole non bastano per stabilire se la proposta funzioni. Nel caso illustrato la valutazione si ferma prima di chiedere un parere all’AI.</p>
    </article>
    <div class="portal-actions">
        <a class="pill" href="{{ route('quiz') }}">Prova il quiz →</a>
        <button type="button" class="pill no-print" hidden data-forecast>Scarica previsioni CSV ↓</button>
        <a href="{{ route('credit') }}">Esplora un altro esempio di credito</a>
    </div>
</div>
@endsection

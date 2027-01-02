@extends('layout', ['discovery' => true])
@section('content')
@use('App\Portal\Bulletin')
<div class="explore" data-cycles>
    <header class="portal-head">
        <p class="kicker">{{ $title }}</p>
        <h1>Come sta POLIS?</h1>
        <x-portal.status :bulletin="$bulletin" />
    </header>
    <section id="leggi">
        <p class="kicker">Repubblica di Nova · Gazzetta ufficiale della simulazione</p>
        <h2>Leggi promulgate dall’IA</h2>
        @forelse(config('polis.promulgated_laws', []) as $law)
            <article class="law">
                <header>
                    <h3>Legge n. {{ $law['number'] }} · {{ $law['title'] }}</h3>
                    <p>Approvata il {{ $law['approved_on'] }} · Promulgata il {{ $law['promulgated_on'] }}</p>
                </header>
                <p>Il Governo IA della Repubblica di Nova promulga la seguente legge.</p>
                @foreach($law['articles'] as $article)
                    <p><strong>Art. {{ $loop->iteration }} — {{ $article['title'] }}</strong></p>
                    @foreach($article['paragraphs'] as $paragraph)
                        <p>{{ $loop->iteration }}. {{ $paragraph }}</p>
                    @endforeach
                @endforeach
                <p>Riferimento dell’atto · {{ $law['reference'] }}</p>
            </article>
        @empty
            <p>Nessuna legge promulgata è disponibile nel registro pubblico. Un parere dell’IA da solo non ha valore di legge.</p>
            <details class="paper">
                <summary>Come leggerai una legge · Facsimile senza valore normativo</summary>
                <article class="law">
                    <header><h3>Esempio · Pubblicità dei conti di Nova</h3>
                        <p>Numero, approvazione e promulgazione · non assegnati</p></header>
                    <p><strong>Art. 1 — Oggetto</strong></p>
                    <p>1. Il Tesoro pubblica, al termine di ciascun anno simulato, le entrate e le spese della Repubblica.</p>
                    <p><strong>Art. 2 — Accesso ai dati</strong></p>
                    <p>1. L’Osservatorio rende consultabili i dati nel Bollettino e indica le informazioni mancanti.</p>
                </article>
            </details>
        @endforelse
    </section>
    <div class="portal-row"><h2>Conti e società</h2><x-portal.cycles :cycles="$bulletin->cycles" /></div>
    <p>M indica il mese simulato. Ogni ciclo dura un anno. Le somme sono espresse in unità monetarie simulate (UM). «n.d.» indica un dato mancante.</p>
    <div aria-live="polite">
        @foreach($bulletin->cycles as $index => $row)
            <section id="m{{ $row['month'] }}" data-cycle>
                <h3>M{{ $row['month'] - 11 }} – M{{ $row['month'] }}</h3>
                <x-portal.metrics :row="$row" society />
                <div class="pair">
                    <article class="paper">
                        <p class="kicker">Contabilità</p>
                        <h3>{{ $row['balance_cent'] < 0 ? 'Disavanzo' : ($row['balance_cent'] > 0 ? 'Avanzo' : 'Pareggio') }}</h3>
                        <p>Il saldo è la differenza tra entrate e uscite. La cassa è il denaro disponibile, il debito è quanto resta da restituire.</p>
                        @if($index)
                            <p>Rispetto al ciclo precedente, la cassa varia di {{ Bulletin::money($row['cash_cent'] - $bulletin->cycles[$index-1]['cash_cent']) }} e il debito di {{ Bulletin::money($row['debt_cent'] - $bulletin->cycles[$index-1]['debt_cent']) }}.</p>
                        @else
                            <p>La serie non comprende i valori di apertura.</p>
                        @endif
                    </article>
                    <article class="paper">
                        <p class="kicker">Parere AI</p>
                        <h3>{{ Bulletin::REVIEWS[$row['review']] }}</h3>
                        <p>Valori mancanti nelle previsioni del ciclo: {{ $row['forecast_gaps'] }}. Un parere ha solo valore consultivo. La pagina non applica politiche.</p>
                        <a href="{{ route('nova.governor') }}">Come funziona il Governatore</a>
                    </article>
                </div>
            </section>
        @endforeach
    </div>
    <h2>Debito e cronologia dei cicli</h2>
    <div class="overflow-table" role="region" aria-label="Cronologia" tabindex="0">
        <table>
            <caption>Conti in UM a fine ciclo · {{ $bulletin->status === 'verified' ? 'Raccolta verificata' : 'Dati dimostrativi W06' }}</caption>
            <thead><tr><th>Mese</th><th>Saldo</th><th>Cassa</th><th>Debito</th><th>Parere AI</th></tr></thead>
            <tbody>
            @php($maxDebt = max(1, ...array_column($bulletin->cycles, 'debt_cent')))
            @foreach($bulletin->cycles as $row)
                <tr>
                    <th scope="row">M{{ $row['month'] }}</th>
                    @foreach(['balance_cent', 'cash_cent', 'debt_cent'] as $key)
                        <td>{{ number_format($row[$key] / 100, 2, ',', '.') }}
                            @if($key === 'debt_cent')<meter aria-label="Debito M{{ $row['month'] }} in centesimi" min="0" max="{{ $maxDebt }}" value="{{ $row[$key] }}"></meter>@endif
                        </td>
                    @endforeach
                    <td>{{ Bulletin::REVIEWS[$row['review']] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <p>Il CSV conserva gli importi in centesimi e lascia vuote le celle senza dati.</p>
    <div class="portal-actions no-print">
        <a class="pill" href="{{ route('bulletin.csv', $bulletin->status === 'verified' ? $bulletin->verifiedAt->format('YmdHis') : 'demo') }}">Scarica serie CSV ↓</a>
        <button class="pill" hidden data-action="print">Stampa bollettino</button>
        <a href="{{ route('research') }}">Fonti e limiti</a>
    </div>
</div>
@endsection

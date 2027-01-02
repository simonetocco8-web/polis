@extends('layout', ['discovery' => true])
@section('content')
<div class="explore">
    <header class="portal-head">
        <p class="kicker">Sala stampa · POLIS in breve</p>
        <h1>Chi decide a Nova?</h1>
        <p>Immagina che la tua città abbia i soldi per un solo progetto. Meglio comprare autobus o aiutare chi ha perso il lavoro? A Nova possiamo provare entrambe le strade e vedere chi ne beneficia.</p>
    </header>
    <h2>Da Platone a Nova</h2>
    <ol class="road">
        <li><b>Il filosofo-re</b>Platone cercava un governante capace di pensare a tutti, anche a chi non conosceva.</li>
        <li><b>L’idea di POLIS</b>Un’IA non ha parenti da favorire. Ma come scopriamo se tratta le persone in modo giusto?</li>
        <li><b>La prova</b>Costruiamo al computer una nazione immaginaria. Così possiamo provare una scelta senza rischi per le persone reali.</li>
    </ol>
    <h2>Come faremo il confronto?</h2>
    <ol class="road">
        <li><b>Due copie</b>Partiamo dalla stessa Nova, con le stesse famiglie e gli stessi soldi.</li>
        <li><b>Una scelta diversa</b>In una copia proviamo la decisione dell’IA. Nell’altra teniamo la vecchia regola.</li>
        <li><b>Anno dopo anno</b>Contiamo quanti trovano lavoro, come vivono le famiglie e quanto resta in cassa.</li>
    </ol>
    <section class="paper mint">
        <p class="kicker">Primo risultato · Prova tecnica</p>
        <h2>Se ripartiamo, otteniamo gli stessi numeri?</h2>
        <dl class="highlights">
            <div><dt>Prove</dt><dd>3</dd></div>
            <div><dt>Per prova</dt><dd>6 mesi</dd></div>
            <div><dt>Risultati riprodotti</dt><dd>3 su 3</dd></div>
        </dl>
        <p>Sì. Ripartendo dagli stessi salvataggi abbiamo ritrovato gli stessi numeri. Resta da scoprire se con l’IA le famiglie vivrebbero meglio.</p>
        <a href="{{ route('research.experiments') }}">Leggi la prova tecnica →</a>
    </section>
    <h2>Tabella di marcia</h2>
    <ol class="road">
        <li class="done"><b>Le regole</b>Fatto · Abbiamo scritto i 71 articoli della Costituzione di Nova.</li>
        <li class="done"><b>Gli abitanti</b>Fatto · Abbiamo creato 100.000 persone immaginarie.</li>
        <li class="done"><b>L’economia</b>Fatto · Abbiamo ripetuto i primi calcoli per verificarli.</li>
        <li class="now"><b>I controlli</b>Ora · Verifichiamo il sistema e come riconoscere i dati mancanti.</li>
        <li><b>Il governo IA</b>In programma · Proveremo decisioni diverse durante la stessa crisi.</li>
        <li><b>I risultati</b>In programma · Pubblicheremo le decisioni, gli effetti e i dubbi rimasti.</li>
    </ol>
    <div class="portal-actions">
        <a href="{{ route('research') }}#citazione">Come citare POLIS</a>
        <a href="{{ route('journal') }}">Diario del progetto</a>
        <button class="pill no-print" data-action="print" hidden>Stampa scheda</button>
    </div>
</div>
@endsection

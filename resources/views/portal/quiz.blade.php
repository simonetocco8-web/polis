@extends('layout', ['discovery' => true])
@section('content')
<div class="explore">
    <p class="kicker">Gioca / Tre domande · Esempio W06</p>
    <h1>{{ $title }}</h1>
    <p>Le risposte restano in questa pagina. Il quiz non registra voti e non modifica la simulazione.</p>
    <div class="paper mint" data-quiz>
        @foreach([
            ['La povertà relativa è indefinita. Che cosa sappiamo?', ['Non ci sono poveri', 'Quella misura non permette di dirlo', 'Tutti sono poveri'], 1, 'Con il reddito mediano a zero, nell’esempio manca una soglia utile per misurare la povertà relativa.'],
            ['La serie si ferma a M144. Che cosa rappresentano i mesi M145–M150?', ['Mesi di una previsione', 'Un semestre già osservato'], 0, 'Ogni previsione guarda avanti di 24 mesi a partire dall’ultima osservazione.'],
            ['La stessa lacuna compare con e senza aiuto. Che cosa concludi?', ['La proposta funziona', 'La proposta ha causato la crisi', 'Servono altre informazioni'], 2, 'I valori mancanti nei due scenari non rivelano l’effetto dell’aiuto.'],
        ] as [$question, $answers, $correct, $reason])
            <section data-question>
                <p class="kicker">Domanda {{ $loop->iteration }} / 3</p>
                <h2 tabindex="-1">{{ $question }}</h2>
                @foreach($answers as $answer)
                    <button class="pill option" type="button" hidden @if($loop->index === $correct) data-correct @endif>{{ $answer }}</button>
                @endforeach
                <details><summary>Soluzione</summary>{{ $answers[$correct] }}. {{ $reason }}</details>
                <p role="status"></p>
                <button type="button" class="pill" data-next hidden>{{ $loop->last ? 'Vedi punteggio' : 'Prossima domanda' }} →</button>
            </section>
        @endforeach
        <section hidden data-score>
            <h2 tabindex="-1"></h2>
            <p>Un valore mancante può cambiare la lettura di un’intera serie.</p>
            <button type="button" class="pill" data-restart>Riprova</button>
        </section>
    </div>
    <a href="{{ route('story') }}">Leggi la storia della crisi del credito →</a>
</div>
@endsection

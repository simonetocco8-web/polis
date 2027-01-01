@props(['bulletin'])
<div class="edition">
    @if($bulletin->status === 'verified')
        <strong>Aggregati verificati</strong> · La verifica riguarda la raccolta, non l’efficacia delle politiche.
    @else
        <strong>Dati dimostrativi · W06</strong> · {{ match ($bulletin->status) {
            'invalid' => 'Raccolta non valida.',
            'stale' => 'Raccolta obsoleta da oltre 24 ore.',
            default => 'Raccolta verificata assente.',
        } }}
    @endif
    <span>Ultimo aggiornamento verificato
        @if($bulletin->verifiedAt)
            <time datetime="{{ $bulletin->verifiedAt->format(DATE_ATOM) }}">{{ $bulletin->verifiedAt->format('d/m/Y H:i') }} UTC</time>
        @else
            non disponibile
        @endif
    </span>
</div>

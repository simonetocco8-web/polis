<?php

namespace App\Portal;

use DateTimeImmutable;

final readonly class Bulletin
{
    public const COLUMNS = ['month', 'balance_cent', 'cash_cent', 'debt_cent', 'population', 'employed', 'unemployed', 'forecast_gaps', 'review'];

    public const REVIEWS = [
        'EXCLUDED' => 'Ciclo escluso', 'INCOMPLETE' => 'Dati incompleti', 'VETO' => 'Veto',
        'WAIT' => 'In attesa', 'UNCONFIRMED' => 'Esito da verificare',
        'FAVOURABLE' => 'Favorevole', 'TRADEOFF' => 'Compromesso', 'ADVERSE' => 'Sfavorevole', 'INCONCLUSIVE' => 'Inconcludente',
    ];

    public function __construct(
        public string $status,
        public array $cycles,
        public ?DateTimeImmutable $verifiedAt = null,
    ) {}

    public static function demo(string $reason = 'missing', ?DateTimeImmutable $verifiedAt = null): self
    {
        // POLIS-W06, esempi in centesimi di unità monetaria. Nessuna osservazione demografica.
        $rows = [
            [120, -71262409, 1872036, 80224024, null, null, null, 12, 'EXCLUDED'],
            [132, -54474342, 733061, 133559391, null, null, null, 12, 'EXCLUDED'],
            [144, -74642925, 0, 207469255, null, null, null, 12, 'EXCLUDED'],
        ];

        return new self($reason, array_map(fn ($row) => array_combine(self::COLUMNS, $row), $rows), $verifiedAt);
    }

    public function latest(): array
    {
        return $this->cycles[array_key_last($this->cycles)];
    }

    public function opinions(): int
    {
        return count(array_filter($this->cycles, fn ($row) => in_array($row['review'], ['FAVOURABLE', 'TRADEOFF', 'ADVERSE', 'INCONCLUSIVE'], true)));
    }

    public static function money(int $cents): string
    {
        return number_format($cents / 100, 2, ',', '.').' UM';
    }
}

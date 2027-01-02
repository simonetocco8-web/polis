<?php

namespace App\Http\Controllers;

use App\Portal\AggregateReader;
use App\Portal\Bulletin;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class BulletinController
{
    public function show(AggregateReader $reader): View
    {
        return view('portal.bulletin', ['bulletin' => $reader->read(), 'title' => 'Bollettino della nazione']);
    }

    public function download(AggregateReader $reader, string $edition): StreamedResponse
    {
        $bulletin = $edition === 'demo' ? Bulletin::demo() : $reader->read();
        $stamp = $bulletin->status === 'verified' ? $bulletin->verifiedAt->format('YmdHis') : 'demo';
        abort_unless($edition === $stamp, 409, 'Edizione cambiata. Riapri il bollettino.');

        return response()->streamDownload(static function () use ($bulletin, $stamp): void {
            $out = fopen('php://output', 'w');
            $columns = array_key_exists('mortality', $bulletin->latest())
                ? [...Bulletin::COLUMNS, 'mortality', 'wellbeing']
                : Bulletin::COLUMNS;
            fputcsv($out, ['edition', ...$columns], escape: '');
            foreach ($bulletin->cycles as $row) {
                fputcsv($out, [$stamp, ...array_map(fn ($key) => $row[$key], $columns)], escape: '');
            }
            fclose($out);
        }, "polis-bollettino-{$stamp}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

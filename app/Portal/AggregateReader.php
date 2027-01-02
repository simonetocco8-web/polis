<?php

namespace App\Portal;

use DateTimeImmutable;
use DateTimeZone;
use JsonException;

final class AggregateReader
{
    private const MAX_BYTES = 262144;

    public function read(): Bulletin
    {
        $path = config('polis.aggregates');
        if (! is_file($path)) {
            return Bulletin::demo();
        }

        // Il file può scomparire tra il controllo e la lettura.
        $raw = @file_get_contents($path, length: self::MAX_BYTES + 1);
        if ($raw === false || strlen($raw) > self::MAX_BYTES) {
            return Bulletin::demo('invalid');
        }

        try {
            $data = json_decode($raw, false, 8, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return Bulletin::demo('invalid');
        }

        if (! in_array($data->version ?? null, [1, 2], true) || ($data->status ?? null) !== 'verified'
            || ! is_string($data->verified_at ?? null) || str_contains($data->verified_at, "\0")
            || ! is_array($data->cycles ?? null)
            || count((array) $data) !== 4 || ! $data->cycles || count($data->cycles) > 600) {
            return Bulletin::demo('invalid');
        }

        $format = 'Y-m-d\TH:i:s\Z';
        $date = DateTimeImmutable::createFromFormat($format, $data->verified_at, new DateTimeZone('UTC'));
        $now = now()->timestamp;
        if (! $date || $date->format($format) !== $data->verified_at || $date->getTimestamp() > $now) {
            return Bulletin::demo('invalid');
        }

        $cycles = [];
        $previous = null;
        foreach ($data->cycles as $item) {
            if (! is_object($item) || ! $this->valid((array) $item, $previous, $data->version)) {
                return Bulletin::demo('invalid');
            }
            $cycles[] = $previous = (array) $item;
        }

        return $now - $date->getTimestamp() > 86400
            ? Bulletin::demo('stale', $date)
            : new Bulletin('verified', $cycles, $date);
    }

    private function valid(array $row, ?array $previous, int $version): bool
    {
        if ($version === 2) {
            foreach (['mortality' => 1000, 'wellbeing' => 100] as $key => $limit) {
                if (! array_key_exists($key, $row)) {
                    return false;
                }
                $value = $row[$key];
                if ($value !== null && ((! is_int($value) && ! is_float($value)) || $value < 0 || $value > $limit)) {
                    return false;
                }
                unset($row[$key]);
            }
        }
        if (count($row) !== count(Bulletin::COLUMNS) || array_diff(Bulletin::COLUMNS, array_keys($row))
            || ! is_string($row['review']) || ! isset(Bulletin::REVIEWS[$row['review']])) {
            return false;
        }
        foreach ($row as $key => $value) {
            if ($key === 'review' || ($value === null && in_array($key, ['population', 'employed', 'unemployed'], true))) {
                continue;
            }
            if (! is_int($value) || abs($value) > 99999999999999 || ($key !== 'balance_cent' && $value < 0)) {
                return false;
            }
        }

        return $row['month'] > 0 && $row['month'] % 12 === 0
            && ($row['population'] === null || $row['population'] >= $row['employed'] + $row['unemployed'])
            && ($previous === null || ($row['month'] === $previous['month'] + 12
                && $row['balance_cent'] === ($row['cash_cent'] - $previous['cash_cent']) - ($row['debt_cent'] - $previous['debt_cent'])));
    }
}

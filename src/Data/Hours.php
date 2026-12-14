<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Data;

/**
 * Opening hours. Same rules as on essen-bestellen.com:
 * week times per day as pairs [from, to] ("HH:MM"); "to" before or equal "from" means past midnight.
 * Special days replace the week time of that date; company holidays close everything.
 */
final class Hours
{
    /** "17" or "9:30" → "17:00" / "09:30"; null if not a time. */
    public static function time(string $t): ?string
    {
        if (!preg_match('/^\s*([01]?\d|2[0-4])(?:[:.]([0-5]\d))?\s*(?:Uhr)?\s*$/iu', $t, $m)) {
            return null;
        }

        return \sprintf('%02d:%02d', (int) $m[1] % 24, (int) ($m[2] ?? 0));
    }

    /** "11:30-14:30, 17-22" → [["11:30","14:30"],["17:00","22:00"]]; "" or "geschlossen" → []; null on error. */
    public static function parseTimes(string $text): ?array
    {
        $text = trim($text);
        if ('' === $text || preg_match('/^(geschlossen|closed|zu|ruhetag|-)$/iu', $text)) {
            return [];
        }
        $out = [];
        foreach (preg_split('/[,;]+/', $text) as $part) {
            $ends = preg_split('/\s*(?:-|–|bis)\s*/u', trim($part));
            if (2 !== \count($ends)) {
                return null;
            }
            $a = self::time($ends[0]);
            $b = self::time($ends[1]);
            if (null === $a || null === $b) {
                return null;
            }
            $out[] = [$a, $b];
        }

        return $out;
    }

    /** "24.12.2026: 11-14" → ['tag' => '2026-12-24', 'zeiten' => [...]]; null on error. */
    public static function parseSpecialLine(string $line): ?array
    {
        if (!preg_match('/^\s*(\d{1,2})\.(\d{1,2})\.(\d{4})\s*:\s*(.*)$/u', $line, $m) || !checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
            return null;
        }
        $times = self::parseTimes($m[4]);

        return null === $times ? null : ['tag' => \sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]), 'zeiten' => $times];
    }

    public static function minutes(string $hhmm): int
    {
        return (int) substr($hhmm, 0, 2) * 60 + (int) substr($hhmm, 3, 2);
    }

    /**
     * Times that apply on one date (Y-m-d): holidays → [], special day → its times, else the week time.
     * null = no week times maintained at all (status unknown).
     */
    public static function timesOn(array $o, string $date): ?array
    {
        if (!empty($o['ferien']['von']) && !empty($o['ferien']['bis']) && $o['ferien']['von'] <= $date && $date <= $o['ferien']['bis']) {
            return [];
        }
        foreach ((array) ($o['sonderzeiten'] ?? []) as $s) {
            if (($s['tag'] ?? null) === $date) {
                return (array) $s['zeiten'];
            }
        }
        $week = \is_array($o['wochenzeiten'] ?? null) ? $o['wochenzeiten'] : [];
        if (!$week) {
            return null;
        }
        $day = Lists::DAYS[(int) gmdate('N', strtotime($date.' 12:00:00 UTC')) - 1];

        return (array) ($week[$day] ?? []);
    }

    /**
     * Open right now? Returns ['open' => bool|null, 'next' => ['tag','von','in'] | null].
     * 'open' is null when no opening hours are maintained.
     */
    public static function status(array $o, \DateTimeImmutable $now): array
    {
        $min = (int) $now->format('G') * 60 + (int) $now->format('i');
        $t = self::timesOn($o, $now->format('Y-m-d'));
        if (null === $t) {
            return ['open' => null, 'next' => null];
        }
        $open = false;
        foreach ($t as $pair) {
            $a = self::minutes($pair[0]);
            $b = self::minutes($pair[1]);
            if ($b > $a ? ($min >= $a && $min < $b) : $min >= $a) {
                $open = true;
            }
        }
        foreach ((array) self::timesOn($o, $now->modify('-1 day')->format('Y-m-d')) as $pair) {
            $a = self::minutes($pair[0]);
            $b = self::minutes($pair[1]);
            if ($b <= $a && $min < $b) {
                $open = true; // rest of yesterday's opening after midnight
            }
        }
        $next = null;
        if (!$open) {
            for ($i = 0; $i <= 42 && !$next; ++$i) {
                $date = $now->modify("+$i day")->format('Y-m-d');
                $froms = [];
                foreach ((array) self::timesOn($o, $date) as $pair) {
                    if ($i > 0 || self::minutes($pair[0]) > $min) {
                        $froms[] = $pair[0];
                    }
                }
                if ($froms) {
                    sort($froms);
                    $next = ['tag' => $date, 'von' => $froms[0], 'in' => $i];
                }
            }
        }

        return ['open' => $open, 'next' => $next];
    }

    /** Is a time-limited category (lunch menu) available now? $z = ['tage'=>[], 'von'=>, 'bis'=>] or null. */
    public static function categoryNow(?array $z, \DateTimeImmutable $now): bool
    {
        if (!$z || empty($z['tage'])) {
            return true;
        }
        $day = Lists::DAYS[(int) $now->format('N') - 1];
        $min = (int) $now->format('G') * 60 + (int) $now->format('i');

        return \in_array($day, (array) $z['tage'], true) && $min >= self::minutes($z['von']) && $min < self::minutes($z['bis']);
    }

    /** "8,50" / "8.5" / "8" → 850; null if not a price. */
    public static function parseMoney(string $text): ?int
    {
        $t = str_replace(['€', ' ', "\u{00A0}"], '', $text);
        if (!preg_match('/^\d{1,5}(?:[.,]\d{1,2})?$/', $t)) {
            return null;
        }

        return (int) round((float) str_replace(',', '.', $t) * 100);
    }

    /** 850 → "8,50" (for input fields). */
    public static function moneyInput(int $cents): string
    {
        return number_format($cents / 100, 2, ',', '');
    }

    /** Lines "Klein = 4,50" → [['name' => 'Klein', 'preis' => 450]]; null if a line cannot be read. */
    public static function parseVariants(string $text): ?array
    {
        $out = [];
        foreach (preg_split('/\R/', $text) as $line) {
            if ('' === trim($line)) {
                continue;
            }
            $p = strrpos($line, '=');
            $price = false === $p ? null : self::parseMoney(substr($line, $p + 1));
            $name = false === $p ? '' : trim(substr($line, 0, $p));
            if (null === $price || '' === $name) {
                return null;
            }
            $out[] = ['name' => mb_substr($name, 0, 80), 'preis' => $price];
        }

        return $out;
    }
}

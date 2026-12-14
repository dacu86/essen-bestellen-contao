<?php
// Schnelle Prüfung der Zeiten-Logik ohne Contao:  php dev/pruefung.php
require __DIR__.'/../src/Data/Lists.php';
require __DIR__.'/../src/Data/Hours.php';
use EssenBestellen\SpeisekarteBundle\Data\Hours;

$n = 0;
$ist = static function (mixed $a, mixed $b, string $was) use (&$n): void {
    ++$n;
    if ($a !== $b) {
        fwrite(STDERR, "FEHLER $was: ".json_encode($a).' statt '.json_encode($b)."\n");
        exit(1);
    }
};
$ist(Hours::parseTimes('11:30-14:30, 17-22'), [['11:30', '14:30'], ['17:00', '22:00']], 'Zeiten');
$ist(Hours::parseTimes('17 bis 1 Uhr'), [['17:00', '01:00']], 'bis');
$ist(Hours::parseTimes(''), [], 'leer');
$ist(Hours::parseTimes('geschlossen'), [], 'geschlossen');
$ist(Hours::parseTimes('elf bis zwei'), null, 'unlesbar');
$ist(Hours::parseSpecialLine('24.12.2026: 11-14'), ['tag' => '2026-12-24', 'zeiten' => [['11:00', '14:00']]], 'Sondertag');
$ist(Hours::parseSpecialLine('31.02.2026: 11-14'), null, 'falsches Datum');
$ist(Hours::parseMoney('8,5'), 850, 'Preis');
$ist(Hours::parseMoney('8.50 €'), 850, 'Preis mit Euro');
$ist(Hours::parseMoney('abc'), null, 'kein Preis');
$ist(Hours::parseVariants("Klein = 4,50\n\nGroß = 6,90"), [['name' => 'Klein', 'preis' => 450], ['name' => 'Groß', 'preis' => 690]], 'Größen');
$ist(Hours::parseVariants('kaputt'), null, 'Größe unlesbar');
$o = ['wochenzeiten' => ['mo' => [], 'di' => [['11:30', '14:30']], 'mi' => [], 'do' => [], 'fr' => [['17:00', '01:00']], 'sa' => [], 'so' => []], 'sonderzeiten' => [['tag' => '2026-12-17', 'zeiten' => [['10:00', '12:00']]]], 'ferien' => ['von' => '2026-12-21', 'bis' => '2026-12-27']];
$um = static fn (string $t) => new DateTimeImmutable($t, new DateTimeZone('Europe/Berlin'));
$ist(Hours::status($o, $um('2026-12-15 12:00'))['open'], true, 'Dienstag mittags offen');
$ist(Hours::status($o, $um('2026-12-14 12:00')), ['open' => false, 'next' => ['tag' => '2026-12-15', 'von' => '11:30', 'in' => 1]], 'Montag zu, morgen offen');
$ist(Hours::status($o, $um('2026-12-19 00:30'))['open'], true, 'Samstag nach Mitternacht noch offen');
$ist(Hours::status($o, $um('2026-12-17 10:30'))['open'], true, 'Sondertag');
$ist(Hours::status($o, $um('2026-12-19 12:00'))['next']['tag'], '2026-12-29', 'nach den Betriebsferien');
$ist(Hours::status(['wochenzeiten' => null], $um('2026-12-15 12:00'))['open'], null, 'ohne Zeiten unbekannt');
$ist(Hours::categoryNow(['tage' => ['di'], 'von' => '11:00', 'bis' => '14:00'], $um('2026-12-15 12:00')), true, 'Mittagstisch');
$ist(Hours::categoryNow(['tage' => ['di'], 'von' => '11:00', 'bis' => '14:00'], $um('2026-12-15 15:00')), false, 'Mittagstisch vorbei');
echo "$n Prüfungen bestanden.\n";

<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Data;

/** Restaurant with menu and opening hours for search engines (schema.org). */
final class Schema
{
    public static function build(array $d, string $siteUrl, string $orderUrl, string $menuWord): ?array
    {
        if (empty($d['karte'])) {
            return null;
        }
        $abs = static fn (string $u) => preg_match('#^https?://#i', $u) ? $u : rtrim($siteUrl, '/').'/'.ltrim($u, '/');
        $sections = [];
        foreach ($d['karte'] as $c) {
            $items = [];
            foreach ($c['gerichte'] as $g) {
                $prices = array_map(static fn ($v) => (int) $v['preis'], array_filter((array) ($g['varianten'] ?? []), static fn ($v) => isset($v['preis'])));
                $item = ['@type' => 'MenuItem', 'name' => $g['name'], 'offers' => ['@type' => 'Offer', 'price' => number_format(($prices ? min($prices) : (int) $g['preis']) / 100, 2, '.', ''), 'priceCurrency' => 'EUR']];
                if (!empty($g['beschreibung'])) {
                    $item['description'] = $g['beschreibung'];
                }
                if (!empty($g['bild'])) {
                    $item['image'] = $abs($g['bild']);
                }
                $marks = (array) ($g['merkmale'] ?? []);
                $diet = [];
                if (\in_array('vegan', $marks, true)) {
                    $diet[] = 'https://schema.org/VeganDiet';
                }
                if (array_intersect(['vegan', 'vegetarisch'], $marks)) {
                    $diet[] = 'https://schema.org/VegetarianDiet';
                }
                if (\in_array('halal', $marks, true)) {
                    $diet[] = 'https://schema.org/HalalDiet';
                }
                if ($diet) {
                    $item['suitableForDiet'] = $diet;
                }
                $items[] = $item;
            }
            $sections[] = ['@type' => 'MenuSection', 'name' => '' !== (string) $c['name'] ? $c['name'] : $menuWord, 'hasMenuItem' => $items];
        }
        $r = $d['restaurant'];
        $s = ['@context' => 'https://schema.org', '@type' => 'Restaurant', 'name' => $r['name'], 'url' => rtrim($siteUrl, '/').'/', 'hasMenu' => ['@type' => 'Menu', 'hasMenuSection' => $sections]];
        if (!empty($r['strasse']) || !empty($r['ort'])) {
            $s['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $r['strasse'] ?? '', 'postalCode' => $r['plz'] ?? '', 'addressLocality' => $r['ort'] ?? '', 'addressCountry' => 'DE'];
        }
        if (!empty($r['telefon'])) {
            $s['telephone'] = $r['telefon'];
        }
        if (!empty($r['kueche'])) {
            $s['servesCuisine'] = $r['kueche'];
        }
        $names = ['mo' => 'Monday', 'di' => 'Tuesday', 'mi' => 'Wednesday', 'do' => 'Thursday', 'fr' => 'Friday', 'sa' => 'Saturday', 'so' => 'Sunday'];
        $spec = [];
        foreach ((array) ($d['oeffnung']['wochenzeiten'] ?? []) as $day => $pairs) {
            foreach ((array) $pairs as $p) {
                if (isset($names[$day])) {
                    $spec[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'https://schema.org/'.$names[$day], 'opens' => $p[0], 'closes' => $p[1]];
                }
            }
        }
        if ($spec) {
            $s['openingHoursSpecification'] = $spec;
        }
        if (!empty($d['bewertungen']['anzahl'])) {
            $s['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => (float) $d['bewertungen']['schnitt'], 'reviewCount' => (int) $d['bewertungen']['anzahl']];
        }
        if ($orderUrl) {
            $s['potentialAction'] = ['@type' => 'OrderAction', 'target' => $orderUrl];
        }

        return $s;
    }
}

<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Data;

use Contao\CoreBundle\Image\Studio\Studio;
use Contao\StringUtil;
use Doctrine\DBAL\Connection;

/** Menu maintained in Contao. Returns the same shape as the interface of essen-bestellen.com. */
class LocalSource
{
    public function __construct(
        private readonly Connection $db,
        private readonly Studio $studio,
    ) {
    }

    public function data(array $m, bool $withImages = true): array
    {
        $week = [];
        $any = false;
        foreach (Lists::DAYS as $d) {
            $raw = Text::plain($m['hours'.ucfirst($d)] ?? '');
            $any = $any || '' !== trim($raw);
            $week[$d] = Hours::parseTimes($raw) ?? [];
        }
        $today = date('Y-m-d');
        $special = [];
        foreach (preg_split('/\R/', Text::plain($m['special'] ?? '')) as $line) {
            $s = Hours::parseSpecialLine($line);
            if ($s && $s['tag'] >= $today) {
                $special[] = $s;
            }
        }
        usort($special, static fn ($a, $b) => strcmp($a['tag'], $b['tag']));
        $from = $m['holidayFrom'] ? date('Y-m-d', (int) $m['holidayFrom']) : '';
        $to = $m['holidayTo'] ? date('Y-m-d', (int) $m['holidayTo']) : '';
        $holiday = $from && $to && $to >= $today ? ['von' => $from, 'bis' => $to, 'laeuft' => $from <= $today] : null;

        $dishes = [];
        $rows = $this->db->fetchAllAssociative(
            "SELECT d.* FROM tl_ebsk_dish d JOIN tl_ebsk_category c ON c.id = d.pid WHERE c.pid = ? AND c.published = 1 AND d.published = 1 ORDER BY d.sorting, d.id",
            [(int) $m['id']],
        );
        foreach ($rows as $r) {
            $dishes[(int) $r['pid']][] = $this->dish($r, $today, $withImages);
        }
        $karte = [];
        foreach ($this->db->fetchAllAssociative('SELECT id, title FROM tl_ebsk_category WHERE pid = ? AND published = 1 ORDER BY sorting, id', [(int) $m['id']]) as $c) {
            if (!empty($dishes[(int) $c['id']])) {
                $karte[] = ['id' => 'c'.$c['id'], 'name' => Text::plain($c['title']), 'zeiten' => null, 'jetztVerfuegbar' => true, 'gerichte' => $dishes[(int) $c['id']]];
            }
        }
        $url = Text::plain($m['orderUrl'] ?? '');

        return [
            'version' => 1,
            'restaurant' => [
                'name' => Text::plain($m['name'] ?: $m['title']),
                'strasse' => Text::plain($m['street']),
                'plz' => Text::plain($m['zip']),
                'ort' => Text::plain($m['city']),
                'telefon' => Text::plain($m['phone']),
                'kueche' => [],
                'logo' => null,
                'titelbild' => null,
                'farbe' => null,
            ],
            'bestellung' => ['url' => $url, 'moeglich' => '' !== $url],
            'oeffnung' => ['wochenzeiten' => $any ? $week : null, 'sonderzeiten' => $special, 'ferien' => $holiday],
            'karte' => $karte,
            'bewertungen' => null,
            'gutscheine' => [],
            'treuebonus' => null,
        ];
    }

    private function dish(array $r, string $today, bool $withImages): array
    {
        $image = null;
        if ($withImages && $r['image']) {
            $figure = $this->studio->createFigureBuilder()->fromUuid($r['image'])->setSize([320, 320, 'crop'])->buildIfResourceExists();
            $image = $figure?->getImage()->getImageSrc();
        }
        $pick = static fn (mixed $stored, array $allowed) => array_values(array_intersect($allowed, array_map(Text::plain(...), StringUtil::deserialize($stored, true))));

        return [
            'id' => 'd'.$r['id'],
            'name' => Text::plain($r['title']),
            'beschreibung' => Text::plain($r['description']),
            'preis' => (int) $r['price'],
            'varianten' => Hours::parseVariants(Text::plain($r['variants'])) ?? [],
            'extras' => [],
            'allergene' => $pick($r['allergens'], Lists::ALLERGENS),
            'zusatzstoffe' => $pick($r['additives'], Lists::ADDITIVES),
            'weitereHinweise' => Text::plain($r['notes']),
            'merkmale' => $pick($r['labels'], Lists::LABELS),
            'bild' => $image,
            'bildSymbol' => false,
            'ausverkauft' => $r['soldout'] === $today,
        ];
    }
}

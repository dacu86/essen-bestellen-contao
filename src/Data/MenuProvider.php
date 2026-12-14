<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Data;

use Doctrine\DBAL\Connection;

class MenuProvider
{
    private array $loaded = [];

    public function __construct(
        private readonly Connection $db,
        private readonly LocalSource $local,
        private readonly RemoteSource $remote,
    ) {
    }

    public function row(int $id): ?array
    {
        return $this->db->fetchAssociative('SELECT * FROM tl_ebsk_menu WHERE id = ?', [$id]) ?: null;
    }

    /** Settings and data of one menu: ['row' => …, 'data' => array|null, 'connected' => bool]; null if it does not exist. */
    public function get(int $id): ?array
    {
        if (!\array_key_exists($id, $this->loaded)) {
            $row = $this->row($id);
            if (!$row) {
                return $this->loaded[$id] = null;
            }
            $connected = 'connected' === $row['mode'];
            $data = $connected ? ('' === (string) $row['apiKey'] ? null : $this->remote->data($row)) : $this->local->data($row);
            $this->loaded[$id] = ['row' => $row, 'data' => $data, 'connected' => $connected];
        }

        return $this->loaded[$id];
    }

    /** Restaurant time: essen-bestellen.com works in German time; a stand-alone site uses the site's time zone. */
    public function now(bool $connected): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', $connected ? new \DateTimeZone('Europe/Berlin') : null);
    }

    public static function orderUrl(?array $data): string
    {
        $u = (string) ($data['bestellung']['url'] ?? '');

        return preg_match('#^https?://[^\s<>"\']+$#i', $u) ? $u : '';
    }

    public static function color(array $row, ?array $data): string
    {
        foreach ([$row['color'] ?? '', $data['restaurant']['farbe'] ?? ''] as $c) {
            $c = ltrim((string) $c, '#');
            if (preg_match('/^[0-9a-f]{6}$/i', $c)) {
                return '#'.$c;
            }
        }

        return '';
    }
}

<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Data;

use Doctrine\DBAL\Connection;
use EssenBestellen\SpeisekarteBundle\EssenBestellenSpeisekarteBundle;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Menu from essen-bestellen.com. Asked at most every five minutes; the last good answer is kept in the
 * database and shown while the service cannot be reached.
 */
class RemoteSource
{
    private const SECONDS = 300;

    public function __construct(
        private readonly Connection $db,
        private readonly HttpClientInterface $http,
        private readonly CacheItemPoolInterface $cache,
        private readonly string $apiUrl,
    ) {
    }

    public function data(array $m): ?array
    {
        $item = $this->cache->getItem($this->cacheKey((int) $m['id'], (string) $m['apiKey']));
        if ($item->isHit()) {
            return true === $item->get() ? $this->last($m) : $item->get();
        }
        $r = $this->request((string) $m['apiKey'], (string) ($m['remoteEtag'] ?? ''), $this->last($m));
        $this->store((int) $m['id'], $r);
        if ('' === $r['error']) {
            $this->cache->save($item->set($r['data'])->expiresAfter(self::SECONDS));

            return $r['data'];
        }
        // Do not ask again on every page view while the service is unreachable.
        $this->cache->save($item->set(true)->expiresAfter(60));

        return $r['refused'] ? null : $this->last($m);
    }

    /**
     * Try out a key (when it is entered in the back end). Only a good answer is stored, so a mistyped key
     * never destroys the copy of a working one. Returns [data|null, error text].
     */
    public function connect(int $id, string $key): array
    {
        $r = $this->request($key, '', null);
        if ('' === $r['error']) {
            $this->store($id, $r);
            $this->cache->deleteItem($this->cacheKey($id, $key));
        }

        return [$r['data'], $r['error']];
    }

    private function cacheKey(int $id, string $key): string
    {
        return 'ebsk_remote_'.$id.'_'.substr(sha1($key), 0, 12);
    }

    private function store(int $id, array $r): void
    {
        if ('' === $r['error']) {
            $set = ['remoteError' => '', 'remoteTime' => time()];
            if (!$r['notModified']) {
                $set += ['remoteData' => json_encode($r['data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'remoteEtag' => $r['etag']];
            }
        } else {
            $set = ['remoteError' => mb_substr($r['error'], 0, 250)];
            if ($r['refused']) {
                // The key was switched off or renewed: an old copy must not stay online.
                $set += ['remoteData' => null, 'remoteEtag' => ''];
            }
        }
        $this->db->update('tl_ebsk_menu', $set, ['id' => $id]);
    }

    private function request(string $key, string $etag, ?array $last): array
    {
        $out = ['data' => null, 'error' => '', 'etag' => '', 'notModified' => false, 'refused' => false];
        try {
            $headers = ['Authorization' => 'Bearer '.$key, 'Accept' => 'application/json', 'User-Agent' => 'essen-bestellen-speisekarte/'.EssenBestellenSpeisekarteBundle::VERSION.'; Contao'];
            if ('' !== $etag && $last) {
                $headers['If-None-Match'] = $etag;
            }
            $res = $this->http->request('GET', $this->apiUrl, ['headers' => $headers, 'timeout' => 6, 'max_duration' => 8]);
            $code = $res->getStatusCode();
            if (304 === $code && $last) {
                return ['data' => $last, 'notModified' => true] + $out;
            }
            $body = json_decode($res->getContent(false), true);
            if (200 === $code && \is_array($body) && \is_array($body['karte'] ?? null) && isset($body['restaurant'])) {
                return ['data' => $body, 'etag' => $res->getHeaders(false)['etag'][0] ?? ''] + $out;
            }
            $out['error'] = \is_array($body) && !empty($body['fehler']) ? strip_tags((string) $body['fehler']) : 'HTTP '.$code;
            $out['refused'] = 401 === $code || 403 === $code;
        } catch (\Throwable $e) {
            $out['error'] = $e->getMessage();
        }

        return $out;
    }

    private function last(array $m): ?array
    {
        $d = empty($m['remoteData']) ? null : json_decode((string) $m['remoteData'], true);

        return \is_array($d) ? $d : null;
    }
}

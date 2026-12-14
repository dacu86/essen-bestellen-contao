<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\EventListener;

use Contao\CoreBundle\DataContainer\DataContainerOperation;
use Contao\CoreBundle\DataContainer\RecordLabel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\DataContainer;
use Contao\StringUtil;
use Doctrine\DBAL\Connection;
use EssenBestellen\SpeisekarteBundle\Data\Hours;
use EssenBestellen\SpeisekarteBundle\Data\RemoteSource;
use EssenBestellen\SpeisekarteBundle\Data\Text;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/** Checks and helpers of the input masks in the back end. */
class DcaListener
{
    public function __construct(
        private readonly Connection $db,
        private readonly RemoteSource $remote,
        private readonly UrlGeneratorInterface $router,
    ) {
    }

    private function error(string $key, string ...$args): \Exception
    {
        return new \Exception(\sprintf($GLOBALS['TL_LANG']['EBSK']['errors'][$key], ...$args));
    }

    /** Labels of list rows contain markup. Contao 6 wants that said explicitly, Contao 5 takes the string as it is. */
    private function html(string $html): RecordLabel|string
    {
        return class_exists(RecordLabel::class) ? RecordLabel::fromHtml($html) : $html;
    }

    // ----- dish -----

    #[AsCallback(table: 'tl_ebsk_dish', target: 'fields.price.load')]
    public function loadPrice(mixed $value): string
    {
        return (int) $value > 0 ? Hours::moneyInput((int) $value) : '';
    }

    #[AsCallback(table: 'tl_ebsk_dish', target: 'fields.price.save')]
    public function savePrice(mixed $value): int
    {
        if ('' === trim((string) $value)) {
            return 0;
        }

        return Hours::parseMoney((string) $value) ?? throw $this->error('price');
    }

    #[AsCallback(table: 'tl_ebsk_dish', target: 'fields.variants.save')]
    public function saveVariants(mixed $value): string
    {
        if (null === Hours::parseVariants(Text::plain($value))) {
            throw $this->error('variants');
        }

        return trim((string) $value);
    }

    /** "Sold out today" is stored as today's date, so it ends by itself. */
    #[AsCallback(table: 'tl_ebsk_dish', target: 'fields.soldout.load')]
    public function loadSoldout(mixed $value): string
    {
        return $value === date('Y-m-d') ? '1' : '';
    }

    #[AsCallback(table: 'tl_ebsk_dish', target: 'fields.soldout.save')]
    public function saveSoldout(mixed $value): string
    {
        return $value ? date('Y-m-d') : '';
    }

    #[AsCallback(table: 'tl_ebsk_dish', target: 'list.label.label')]
    public function dishRow(array $row): RecordLabel|string
    {
        $variants = Hours::parseVariants(Text::plain($row['variants'])) ?? [];
        $price = $variants ? min(array_column($variants, 'preis')) : (int) $row['price'];
        $labels = array_map(static fn ($l) => $GLOBALS['TL_LANG']['EBSK']['labels'][$l] ?? $l, StringUtil::deserialize($row['labels'], true));
        if ($row['soldout'] === date('Y-m-d')) {
            $labels[] = $GLOBALS['TL_LANG']['EBSK']['status']['soldout'];
        }

        return $this->html(\sprintf(
            '%s <span class="label-info">%s%s €%s</span>',
            StringUtil::specialchars(Text::plain($row['title'])),
            $variants ? '&ge; ' : '',
            Hours::moneyInput($price),
            $labels ? ' · '.StringUtil::specialchars(implode(', ', $labels)) : '',
        ));
    }

    // ----- category -----

    #[AsCallback(table: 'tl_ebsk_category', target: 'list.label.label')]
    public function categoryRow(array $row): RecordLabel|string
    {
        $n = (int) $this->db->fetchOne('SELECT COUNT(*) FROM tl_ebsk_dish WHERE pid = ?', [(int) $row['id']]);

        return $this->html(\sprintf('%s <span class="label-info">%d</span>', StringUtil::specialchars(Text::plain($row['title'])), $n));
    }

    // ----- menu -----

    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.hoursMo.save')]
    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.hoursDi.save')]
    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.hoursMi.save')]
    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.hoursDo.save')]
    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.hoursFr.save')]
    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.hoursSa.save')]
    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.hoursSo.save')]
    public function saveHours(mixed $value): string
    {
        if (null === Hours::parseTimes(Text::plain($value))) {
            throw $this->error('hours');
        }

        return trim((string) $value);
    }

    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.special.save')]
    public function saveSpecial(mixed $value): string
    {
        foreach (preg_split('/\R/', Text::plain($value)) as $line) {
            if ('' !== trim($line) && null === Hours::parseSpecialLine($line)) {
                throw $this->error('special', trim($line));
            }
        }

        return trim((string) $value);
    }

    /** The key is tried out before it is saved; a wrong one never replaces a working one. */
    #[AsCallback(table: 'tl_ebsk_menu', target: 'fields.apiKey.save')]
    public function saveKey(mixed $value, DataContainer $dc): string
    {
        $key = trim((string) $value);
        if ('' === $key) {
            throw $this->error('keyMissing');
        }
        [, $error] = $this->remote->connect((int) $dc->id, $key);
        if ('' !== $error) {
            throw $this->error('keyRefused', $error);
        }

        return $key;
    }

    #[AsCallback(table: 'tl_ebsk_menu', target: 'list.label.label')]
    public function menuLabel(array $row): RecordLabel|string
    {
        $t = $GLOBALS['TL_LANG']['EBSK']['status'];
        if ('connected' === $row['mode']) {
            $data = $row['remoteData'] ? json_decode((string) $row['remoteData'], true) : null;
            $info = match (true) {
                '' !== (string) $row['remoteError'] => \sprintf($t['error'], Text::plain($row['remoteError'])),
                \is_array($data) => \sprintf($t['connected'], (string) ($data['restaurant']['name'] ?? ''), date('d.m.Y H:i', (int) $row['remoteTime'])),
                default => $t['pending'],
            };
        } else {
            $info = \sprintf(
                $t['local'],
                (int) $this->db->fetchOne('SELECT COUNT(*) FROM tl_ebsk_category WHERE pid = ?', [(int) $row['id']]),
                (int) $this->db->fetchOne('SELECT COUNT(*) FROM tl_ebsk_dish d JOIN tl_ebsk_category c ON c.id = d.pid WHERE c.pid = ?', [(int) $row['id']]),
            );
        }

        return $this->html(StringUtil::specialchars(Text::plain($row['title'])).' <span class="label-info">['.StringUtil::specialchars($info).']</span>');
    }

    /** Categories and the enquiry only make sense while the menu is maintained here. */
    #[AsCallback(table: 'tl_ebsk_menu', target: 'list.operations.children.button')]
    public function childrenButton(DataContainerOperation $operation): void
    {
        if ('connected' === ($operation->getRecord()['mode'] ?? '')) {
            $operation->hide();
        }
    }

    #[AsCallback(table: 'tl_ebsk_menu', target: 'list.operations.transfer.button')]
    public function transferButton(DataContainerOperation $operation): void
    {
        $row = $operation->getRecord();
        if ('connected' === ($row['mode'] ?? '')) {
            $operation->hide();

            return;
        }
        $operation->setUrl($this->router->generate('ebsk_transfer', ['id' => (int) $row['id']]));
    }
}

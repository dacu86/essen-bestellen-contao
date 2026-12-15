<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\StringUtil;
use EssenBestellen\SpeisekarteBundle\Data\Hours;
use EssenBestellen\SpeisekarteBundle\Data\Lists;
use EssenBestellen\SpeisekarteBundle\Data\MenuProvider;
use EssenBestellen\SpeisekarteBundle\Data\Schema;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(type: 'ebsk_menu', category: 'essen_bestellen')]
class MenuController extends AbstractEbskController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $m = $this->prepare($template, $model, $request);
        if (!$m || empty($m['data']['karte'])) {
            return $this->noData($template, $request, $m);
        }
        $d = $m['data'];
        $now = $this->menus->now($m['connected']);
        $used = [];
        $cats = [];
        foreach ($d['karte'] as $c) {
            foreach ($c['gerichte'] as &$g) {
                $g['merkmale'] = array_values(array_intersect(Lists::LABELS, (array) ($g['merkmale'] ?? [])));
                $g['varianten'] = array_values(array_filter((array) ($g['varianten'] ?? []), static fn ($v) => \is_array($v) && isset($v['name'], $v['preis'])));
                // Auswahl mit Regel (Beläge, Soßen, Beilagen …) und Extras: als Zeilen für die aufklappbare Liste unter dem Gericht
                $named = static fn ($list) => array_values(array_filter((array) $list, static fn ($o) => \is_array($o) && '' !== (string) ($o['name'] ?? '')));
                $options = static fn ($list) => array_map(static fn ($o) => ['name' => (string) $o['name'], 'price' => (int) ($o['preis'] ?? 0), 'from' => !empty($o['ab'])], $named($list));
                $g['choices'] = [];
                foreach ($named($g['auswahl'] ?? []) as $group) {
                    if ($o = $options($group['optionen'] ?? [])) {
                        $g['choices'][] = ['title' => (string) $group['name'], 'rule' => (string) ($group['regel'] ?? ''), 'options' => $o];
                    }
                }
                if ($o = $options($g['extras'] ?? [])) {
                    $g['choices'][] = ['title' => null, 'rule' => '', 'options' => $o];
                }
                $used += array_flip($g['merkmale']);
            }
            unset($g);
            $c['available'] = Hours::categoryNow($c['zeiten'] ?? null, $now);
            $cats[] = $c;
        }
        $options = StringUtil::deserialize($model->ebskOptions, true);
        $url = MenuProvider::orderUrl($d);
        $template->set('categories', $cats);
        $template->set('filters', array_values(array_filter(Lists::LABELS, static fn ($l) => isset($used[$l]) || ('vegetarisch' === $l && isset($used['vegan'])))));
        $template->set('options', array_fill_keys($options, true));
        $template->set('order_url', $url);
        $schema = $m['row']['schemaOrg'] && !$this->isBackendScope($request) ? Schema::build($d, $request->getSchemeAndHttpHost().$request->getBasePath(), $url, $GLOBALS['TL_LANG']['EBSK']['menu']) : null;
        $template->set('schema', $schema ? json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) : '');

        return $template->getResponse();
    }
}

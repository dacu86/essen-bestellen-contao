<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use EssenBestellen\SpeisekarteBundle\Data\Hours;
use EssenBestellen\SpeisekarteBundle\Data\Lists;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(type: 'ebsk_hours', category: 'essen_bestellen')]
class HoursController extends AbstractEbskController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $m = $this->prepare($template, $model, $request);
        $o = $m['data']['oeffnung'] ?? null;
        if (!$o || empty($o['wochenzeiten'])) {
            return $this->hint($template, $request, $m ? 'noHours' : 'noMenu');
        }
        $t = $GLOBALS['TL_LANG']['EBSK'];
        $now = $this->menus->now($m['connected']);
        $status = null;
        if ($model->ebskStatus) {
            $s = Hours::status($o, $now);
            if (null !== $s['open']) {
                $text = $s['open'] ? $t['openNow'] : $t['closedNow'];
                if (!$s['open'] && $s['next']) {
                    $n = $s['next'];
                    $ts = strtotime($n['tag'].' 12:00:00 UTC');
                    $text .= ' – '.match (true) {
                        0 === $n['in'] => \sprintf($t['opensToday'], $n['von']),
                        1 === $n['in'] => \sprintf($t['opensTomorrow'], $n['von']),
                        default => \sprintf($t['opensOn'], $n['in'] < 7 ? $GLOBALS['TL_LANG']['DAYS'][(int) gmdate('w', $ts)] : gmdate('d.m.', $ts), $n['von']),
                    };
                }
                $status = ['open' => $s['open'], 'text' => $text];
            }
        }
        $times = static fn (array $pairs) => $pairs ? implode(', ', array_map(static fn ($p) => $p[0].'–'.$p[1], $pairs)) : $t['closed'];
        $date = static fn (string $iso) => gmdate('d.m.Y', strtotime($iso.' 12:00:00 UTC'));
        $today = (int) $now->format('N') - 1;
        $week = [];
        foreach (Lists::DAYS as $i => $day) {
            $week[] = ['name' => $GLOBALS['TL_LANG']['DAYS'][($i + 1) % 7], 'times' => $times((array) ($o['wochenzeiten'][$day] ?? [])), 'today' => $i === $today];
        }
        $template->set('status', $status);
        $template->set('week', $week);
        $template->set('holiday', !empty($o['ferien']['von']) ? \sprintf($t['holiday'], $date($o['ferien']['von']), $date($o['ferien']['bis'])) : '');
        $template->set('special', array_map(static fn ($s) => ['day' => $date($s['tag']), 'times' => $times((array) $s['zeiten'])], \array_slice((array) ($o['sonderzeiten'] ?? []), 0, 8)));

        return $template->getResponse();
    }
}

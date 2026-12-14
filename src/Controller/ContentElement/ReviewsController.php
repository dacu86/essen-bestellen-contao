<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(type: 'ebsk_reviews', category: 'essen_bestellen')]
class ReviewsController extends AbstractEbskController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $m = $this->prepare($template, $model, $request);
        $b = $m['data']['bewertungen'] ?? null;
        if (!$b || empty($b['anzahl'])) {
            return $this->hint($template, $request, $m ? 'noReviews' : 'noMenu');
        }
        $t = $GLOBALS['TL_LANG']['EBSK'];
        $stars = static fn ($n) => max(0, min(5, (int) round((float) $n)));
        $n = (int) $b['anzahl'];
        $template->set('average_stars', $stars($b['schnitt']));
        $template->set('summary', \sprintf(1 === $n ? $t['reviewsOne'] : $t['reviewsMany'], number_format((float) $b['schnitt'], 1, str_starts_with($request->getLocale(), 'de') ? ',' : '.', ''), $n));
        $template->set('reviews', array_map(
            static fn ($r) => ['stars' => $stars($r['sterne'] ?? 0), 'name' => (string) ($r['name'] ?? ''), 'text' => (string) ($r['text'] ?? '')],
            \array_slice((array) ($b['neueste'] ?? []), 0, max(0, min(10, (int) $model->ebskCount))),
        ));

        return $template->getResponse();
    }
}

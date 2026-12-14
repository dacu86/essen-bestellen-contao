<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use EssenBestellen\SpeisekarteBundle\Data\MenuProvider;
use EssenBestellen\SpeisekarteBundle\Data\Text;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(type: 'ebsk_button', category: 'essen_bestellen')]
class ButtonController extends AbstractEbskController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $m = $this->prepare($template, $model, $request);
        $url = MenuProvider::orderUrl($m['data'] ?? null);
        if (!$url) {
            return $this->hint($template, $request, $m ? 'noOrderUrl' : 'noMenu');
        }
        $template->set('order_url', $url);
        $template->set('text', Text::plain($model->ebskText) ?: $GLOBALS['TL_LANG']['EBSK']['orderOnline']);
        $template->set('floating', (bool) $model->ebskFloating && !$this->isBackendScope($request));

        return $template->getResponse();
    }
}

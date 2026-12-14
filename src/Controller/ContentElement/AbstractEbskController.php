<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\System;
use EssenBestellen\SpeisekarteBundle\Data\MenuProvider;
use EssenBestellen\SpeisekarteBundle\EssenBestellenSpeisekarteBundle;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class AbstractEbskController extends AbstractContentElementController
{
    public function __construct(protected readonly MenuProvider $menus)
    {
    }

    /** Loads the menu of the element and sets what every template needs. Returns null if the menu is gone. */
    protected function prepare(FragmentTemplate $template, ContentModel $model, Request $request): ?array
    {
        $this->initializeContaoFramework();
        System::loadLanguageFile('default');
        $template->set('t', $GLOBALS['TL_LANG']['EBSK']);
        $template->set('ebsk_version', EssenBestellenSpeisekarteBundle::VERSION);
        $template->set('hint', '');
        $template->set('decimal', str_starts_with($request->getLocale(), 'de') ? ',' : '.');
        $m = $this->menus->get((int) $model->ebskMenu);
        $template->set('color', $m ? MenuProvider::color($m['row'], $m['data']) : '');

        return $m;
    }

    /** A set-up hint is shown in the back end only, so visitors never see it. */
    protected function hint(FragmentTemplate $template, Request $request, string $key): Response
    {
        if (!$this->isBackendScope($request)) {
            return new Response('');
        }
        $template->set('hint', $GLOBALS['TL_LANG']['EBSK']['hints'][$key]);

        return $template->getResponse();
    }

    protected function noData(FragmentTemplate $template, Request $request, ?array $m): Response
    {
        return $this->hint($template, $request, !$m ? 'noMenu' : ($m['connected'] ? 'notLoaded' : 'noDishes'));
    }
}

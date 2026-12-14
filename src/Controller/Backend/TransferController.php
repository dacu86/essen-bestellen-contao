<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Controller\Backend;

use Contao\BackendUser;
use Contao\CoreBundle\Controller\Backend\AbstractBackendController;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\Message;
use Contao\System;
use Doctrine\DBAL\Connection;
use EssenBestellen\SpeisekarteBundle\Data\LocalSource;
use EssenBestellen\SpeisekarteBundle\Data\MenuProvider;
use EssenBestellen\SpeisekarteBundle\EssenBestellenSpeisekarteBundle;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * "Ask for online ordering": sends an enquiry together with the menu maintained in Contao to essen-bestellen.com,
 * so the restaurant does not have to type its menu a second time. Nothing is sent before a back end user fills in
 * the form and presses the button.
 */
#[Route('%contao.backend.route_prefix%/ebsk/uebernahme/{id}', name: 'ebsk_transfer', requirements: ['id' => '\d+'], defaults: ['_scope' => 'backend'], methods: ['GET', 'POST'])]
class TransferController extends AbstractBackendController
{
    public function __construct(
        private readonly MenuProvider $menus,
        private readonly LocalSource $local,
        private readonly HttpClientInterface $http,
        private readonly Connection $db,
        private readonly string $transferUrl,
    ) {
    }

    public function __invoke(Request $request, int $id): Response
    {
        $this->denyAccessUnlessGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, 'ebsk');
        $row = $this->menus->row($id);
        if (!$row || 'local' !== $row['mode']) {
            throw $this->createNotFoundException();
        }
        System::loadLanguageFile('default');
        $t = $GLOBALS['TL_LANG']['EBSK']['transfer'];
        $data = $this->local->data($row, false);
        $user = $this->getUser();
        $form = [
            'name' => $user instanceof BackendUser ? (string) $user->name : '',
            'email' => $user instanceof BackendUser ? (string) $user->email : '',
            'phone' => $data['restaurant']['telefon'],
            'message' => '',
        ];
        $error = '';

        if ($request->isMethod('POST')) {
            foreach (array_keys($form) as $k) {
                $form[$k] = trim($request->request->getString($k));
            }
            if (!$request->request->getBoolean('consent')) {
                $error = $t['needConsent'];
            } elseif ('' === $form['name'] || !filter_var($form['email'], FILTER_VALIDATE_EMAIL) || '' === $form['phone']) {
                $error = $t['needContact'];
            } else {
                $error = $this->send($data, $form, $request);
                if ('' === $error) {
                    $this->db->update('tl_ebsk_menu', ['transferTime' => time()], ['id' => $id]);
                    // The back end follows a form only through a redirect; the list shows the confirmation.
                    Message::addConfirmation($t['ok']);

                    return $this->redirect($this->generateUrl('contao_backend', ['do' => 'ebsk']));
                }
            }
        }

        $response = $this->render('@Contao/backend/ebsk_transfer.html.twig', [
            'title' => $t['headline'],
            'headline' => $t['headline'],
            't' => $t,
            'form' => $form,
            'error' => '' === $error ? '' : \sprintf($t['notSent'], $error),
            'before' => $row['transferTime'] ? \sprintf($t['before'], date('d.m.Y', (int) $row['transferTime'])) : '',
            'sent' => \sprintf($t['sent'], \count($data['karte']), array_sum(array_map(static fn ($c) => \count($c['gerichte']), $data['karte']))),
            'back' => $this->generateUrl('contao_backend', ['do' => 'ebsk']),
        ]);
        if ('' !== $error) {
            $response->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $response;
    }

    /** What is sent: restaurant, contact, opening hours and the menu. No photos, no visitor data. Returns the error text or ''. */
    private function send(array $d, array $form, Request $request): string
    {
        $karte = [];
        foreach ($d['karte'] as $c) {
            $karte[] = ['name' => $c['name'], 'gerichte' => array_map(static fn ($g) => [
                'name' => $g['name'],
                'beschreibung' => $g['beschreibung'],
                'preis' => (int) $g['preis'],
                'varianten' => $g['varianten'],
                'allergene' => $g['allergene'],
                'zusatzstoffe' => $g['zusatzstoffe'],
                'weitereHinweise' => $g['weitereHinweise'],
                'merkmale' => $g['merkmale'],
            ], $c['gerichte'])];
        }
        $payload = [
            'quelle' => 'contao',
            'website' => $request->getSchemeAndHttpHost().'/',
            'datenschutz' => true,
            'restaurant' => ['name' => $d['restaurant']['name'], 'strasse' => $d['restaurant']['strasse'], 'plz' => $d['restaurant']['plz'], 'ort' => $d['restaurant']['ort']],
            'kontakt' => ['name' => $form['name'], 'email' => $form['email'], 'telefon' => $form['phone']],
            'nachricht' => $form['message'],
            'oeffnung' => ['wochenzeiten' => $d['oeffnung']['wochenzeiten']],
            'karte' => $karte,
        ];
        try {
            $res = $this->http->request('POST', $this->transferUrl, [
                'json' => $payload,
                'timeout' => 15,
                'headers' => ['User-Agent' => 'essen-bestellen-speisekarte/'.EssenBestellenSpeisekarteBundle::VERSION.'; Contao'],
            ]);
            if (201 === $res->getStatusCode()) {
                return '';
            }
            $body = json_decode($res->getContent(false), true);

            return \is_array($body) && !empty($body['fehler']) ? strip_tags((string) $body['fehler']) : 'HTTP '.$res->getStatusCode();
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }
}

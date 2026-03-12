<?php

namespace Skynettechnologies\SkynetAccessibilityScannerBundle\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\HttpClient\HttpClientInterface;

use Ibexa\Contracts\Core\Repository\UserService;

class DefaultAdminController extends AbstractController
{
    private HttpClientInterface $client;
    private UserService $userService;

    public function __construct(
        HttpClientInterface $client,
        UserService $userService
    ) {
        $this->client = $client;
        $this->userService = $userService;
    }

    /**
     * @Route(
     *     "/index/{page}",
     *     name="skynet_accessibility_scanner_bundle.index.admin",
     *     defaults={"page"=1}
     * )
     */
    public function adminAction(int $page, RequestStack $requestStack): Response
    {
        $request = $requestStack->getCurrentRequest();
        $domain = $request->getHttpHost();

        // ✅ Get Symfony security user
        $securityUser = $this->getUser();

        $username = 'admin';
        $email = 'admin@' . $domain;

        if ($securityUser) {
            $username = $securityUser->getUsername();
            try {
                // ✅ Load full Ibexa user from repository
                $ibexaUser = $this->userService->loadUserByLogin($username);
                $email = $ibexaUser->email ?? $email;

            } catch (\Exception $e) {
                // fallback silently if something fails
            }
        }
        // Example placeholder (since your original code used it)
        $widgetData = [];

        return $this->render(
            '@SkynettechnologiesSkynetAccessibilityScannerBundle/admin/skynetaccessibilityscanner.html.twig',
            [
                'adminName'  => $username,
                'adminEmail' => $email,
                'baseUrl'    => $domain,
            ]
        );
    }
}

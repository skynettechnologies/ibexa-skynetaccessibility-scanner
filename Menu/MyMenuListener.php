<?php

declare(strict_types=1);

namespace Skynettechnologies\SkynetAccessibilityScannerBundle\Menu;

use Ibexa\AdminUi\Menu\Event\ConfigureMenuEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class MyMenuListener implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ConfigureMenuEvent::MAIN_MENU => ['onMenuConfigure', 0],
        ];
    }

    public function onMenuConfigure(ConfigureMenuEvent $event): void
    {
        $menu = $event->getMenu();
        $menu->addChild(
            'skynet_accessibility_scanner',
            [
                'route' => 'skynet_accessibility_scanner_bundle.index.admin',
                'label' => 'SkynetAccessibility Scanner',
                'extras' => [
                    'icon_path' => '/bundles/skynettechnologiesskynetaccessibilityscanner/assets/images/icons/scanner_accessibility.svg',
                ],
            ]
        );
    }
}

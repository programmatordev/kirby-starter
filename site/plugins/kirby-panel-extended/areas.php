<?php

use Kirby\Cms\App;
use Kirby\Cms\User;
use Kirby\Panel\Controller\View\UserFileViewController;
use Kirby\Panel\Panel;
use Programmatordev\PanelExtended\Controller\UserViewController;
use Programmatordev\PanelExtended\Controller\UsersSearchController;
use Programmatordev\PanelExtended\Controller\UsersViewController;

load([
    UserViewController::class => 'controllers/UserViewController.php',
    UsersSearchController::class => 'controllers/UsersSearchController.php',
    UsersViewController::class => 'controllers/UsersViewController.php',
], __DIR__);

return [
    'users' => static function (App $kirby): array {
        // Kirby merges these handlers into the core area only when admins should be hidden.
        if (!$kirby->option('programmatordev.panel-extended.hideAdminUsers', true) || $kirby->user()?->isAdmin() === true) {
            return [];
        }

        return [
            'searches' => [
                'users' => ['action' => UsersSearchController::class],
            ],
            'views' => [
                'users' => ['action' => UsersViewController::class],
                'user' => ['action' => UserViewController::class],
                'user.file' => [
                    'action' => static function (string $parent, string $filename): UserFileViewController {
                        $controller = UserFileViewController::factory($parent, $filename);
                        $owner = $controller->model()->parent();

                        if ($owner instanceof User && $owner->isAdmin()) {
                            Panel::go('/users');
                        }

                        return $controller;
                    },
                ],
            ],
        ];
    },
];

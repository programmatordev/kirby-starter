<?php

namespace Programmatordev\PanelExtended\Controller;

use Kirby\Cms\Users;
use Kirby\Panel\Controller\View\UserViewController as CoreUserViewController;
use Kirby\Panel\Panel;
use Kirby\Panel\Ui\View;

class UserViewController extends CoreUserViewController
{
    public function load(): View
    {
        if ($this->model->isAdmin()) {
            Panel::go('/users');
        }

        return parent::load();
    }

    protected function siblings(): Users
    {
        // Keep hidden admins out of the previous and next profile links.
        return parent::siblings()->filter('isAdmin', false);
    }
}

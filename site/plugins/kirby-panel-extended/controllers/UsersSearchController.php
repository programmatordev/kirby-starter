<?php

namespace Programmatordev\PanelExtended\Controller;

use Kirby\Cms\Users;
use Kirby\Panel\Controller\Search\UsersSearchController as CoreUsersSearchController;

class UsersSearchController extends CoreUsersSearchController
{
    public function models(): Users
    {
        return parent::models()->filter('isAdmin', false);
    }
}

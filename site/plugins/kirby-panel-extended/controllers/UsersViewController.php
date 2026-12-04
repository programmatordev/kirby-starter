<?php

namespace Programmatordev\PanelExtended\Controller;

use Kirby\Cms\User;
use Kirby\Panel\Collector\UsersCollector;
use Kirby\Panel\Controller\View\UsersViewController as CoreUsersViewController;
use Kirby\Panel\Ui\Item\UserItem;

class UsersViewController extends CoreUsersViewController
{
    public function roles(): array
    {
        $roles = parent::roles();
        unset($roles['admin']);

        return $roles;
    }

    public function users(): array
    {
        // Filter in the collector so admins don't count towards pagination.
        $collector = new UsersCollector(
            limit: 20,
            page: $this->request->get('page', 1),
            query: 'kirby.users.filter("isAdmin", false)',
            role: $this->role,
            sortBy: 'username asc',
        );

        $users = $collector->models(paginated: true);

        return [
            'pagination' => $users->pagination()->toArray(),
            'data' => $users->values(fn (User $user) => (new UserItem($user, image: ['cover' => true]))->props()),
        ];
    }
}

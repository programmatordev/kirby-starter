<?php

use Programmatordev\PanelExtended\AccountsField;

load([
    AccountsField::class => 'fields/AccountsField.php',
], __DIR__);

return [
    'accounts' => AccountsField::class,
];

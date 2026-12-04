<?php

use Programmatordev\PanelExtended\AccountPickerField;

load([
    AccountPickerField::class => 'fields/AccountPickerField.php',
], __DIR__);

return [
    'accountpicker' => AccountPickerField::class,
];

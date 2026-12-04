<?php

namespace Programmatordev\PanelExtended;

use Kirby\Form\Field\UserPickerField;

class AccountPickerField extends UserPickerField
{
    public function query(): string
    {
        $query = parent::query() ?? 'kirby.users';

        // Group the query so the filter applies to the result of a conditional expression.
        return '(' . $query . ').filterBy("role", "!=", "admin")';
    }
}

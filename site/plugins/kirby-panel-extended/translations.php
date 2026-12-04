<?php

use Kirby\Data\Data;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;

// Project-level YAML filenames match Kirby locale codes, e.g. pt_PT.yml.
$directory = dirname(__DIR__, 2) . '/translations';
$translations = [];

foreach (Dir::files($directory, absolute: true) as $file) {
    if (in_array(F::extension($file), ['yml', 'yaml'], true)) {
        $translations[F::name($file)] = Data::read($file);
    }
}

return $translations;

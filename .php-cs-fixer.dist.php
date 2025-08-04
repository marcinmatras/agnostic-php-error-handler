<?php

declare(strict_types=1);

use PhpCsFixer\Finder;
use PhpCsFixer\Config;

$finder = Finder::create()
    ->in([
        __DIR__.'/config',
        __DIR__.'/src',
        __DIR__.'/view',
    ])
    ->name(['*.php', '*.phtml'])
    ->ignoreVCSIgnored(true)
;

$config = new Config();

return $config->setRules([
    '@PhpCsFixer' => true,
    '@PHP82Migration' => true,
    '@Symfony' => true,
])
    ->setFinder($finder)
;

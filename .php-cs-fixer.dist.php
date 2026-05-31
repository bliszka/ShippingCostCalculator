<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude([
        'var', 'docker',
    ])
    ->notPath([
        'config/bundles.php',
        'config/reference.php',
    ])
;

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@Symfony' => true,
        'single_line_throw' => false,
        'declare_strict_types' => true,
        'array_push' => true,
        'logical_operators' => true,
        'void_return' => true,
        'is_null' => true,
    ])
    ->setFinder($finder)
;

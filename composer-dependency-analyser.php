<?php

declare(strict_types=1);

/**
 * Copyright (c) 2020-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/factory-bot
 */

use Ergebnis\FactoryBot\Test;
use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // The package is not used directly in production code.
    ->ignoreErrorsOnPackage(
        'doctrine/dbal',
        [
            ComposerDependencyAnalyser\Config\ErrorType::PROD_DEPENDENCY_ONLY_IN_DEV,
        ],
    )
    // The package is not used directly.
    ->ignoreErrorsOnPackage(
        'doctrine/persistence',
        [
            ComposerDependencyAnalyser\Config\ErrorType::UNUSED_DEPENDENCY,
        ],
    )
    // The class intentionally can not be autoloaded.
    ->ignoreUnknownClasses([
        Test\Fixture\DefinitionProvider\CanNotBeAutoloaded\RepositoryDefinitionProviderButCanNotBeAutoloaded::class,
    ]);

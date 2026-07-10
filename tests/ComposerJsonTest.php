<?php

declare(strict_types=1);

namespace SimonSchaufi\ComposerJsonManipulator\Tests;

use SimonSchaufi\ComposerJsonManipulator\ComposerJson;
use SimonSchaufi\ComposerJsonManipulator\Helpers\PropertySorter;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ComposerJsonTest extends TestCase
{
    #[Test]
    public function sorting(): void
    {
        $composerJson = new ComposerJson();
        $composerJson->addRequiredPackage('symfony/console', '^5.5');
        $composerJson->addRequiredPackage('nette/utils', '^3.2');

        self::assertSame([
            'symfony/console' => '^5.5',
            'nette/utils' => '^3.2',
        ], $composerJson->getRequire());
    }

    #[Test]
    public function sortPropertiesAccordingToSchema(): void
    {
        $messyComposerJson = <<<'EOF'
{
    "description": "Mono repository for the File Read-Analyse-Change Tool",
    "autoload": {
        "psr-4": {
            "SimonSchaufi\\ComposerJsonManipulator\\": "packages/composer-json-manipulator/src/"
        }
    },
    "version": "1.0.2",
    "require": {
        "ext-dom": "*",
        "helmich/typo3-typoscript-parser": "^2.8.0",
        "ext-xml": "*",
        "composer-plugin-api": "^2.0",
        "ergebnis/json-printer": "^3.5",
        "php": "^8.2",
        "webmozart/assert": "^1.11 || ^2.0"
    },
    "license": "TEST",
    "extra": {
        "class": "SimonSchaufi\\FractorExtensionInstaller\\InstallerPlugin"
    },
    "config": {
        "allow-plugins": {
            "ergebnis/composer-normalize": true
        }
    },
    "minimum-stability": "dev",
    "keywords": [
        "one",
        "two"
    ],
    "prefer-stable": true,
    "homepage": "https://example.com",
    "authors": [
        {
            "name": "Andreas Wolf",
            "email": "dev@a-w.io",
            "role": "Lead Developer"
        },
        {
            "name": "Simon Schaufelberger",
            "email": "simonschaufi@gmail.com",
            "role": "Lead Developer"
        }
    ],
    "require-dev": {
        "composer/composer": "^2.7",
        "symplify/monorepo-builder": "^11.2",
        "ergebnis/composer-normalize": "^2.42",
        "phpstan/phpstan-phpunit": "^2.0.0",
        "phpunit/phpunit": "^10.5",
        "rector/rector": "^2.0.0",
        "symplify/easy-coding-standard": "^12.3",
        "symplify/rule-doc-generator": "12.1.3"
    },
    "replace": {
        "simonschaufi/composer-json-manipulator": "self.version"
    },
    "type": "project",
    "autoload-dev": {
        "psr-4": {
            "SimonSchaufi\\ComposerJsonManipulator\\Tests\\": "packages/composer-json-manipulator/tests/"
        },
        "classmap": [
            "packages/fractor-doc-generator/stubs"
        ]
    },
    "name": "simonschaufi/fractor-monorepo",
    "bin": [
        "packages/typo3-fractor/bin/typo3-fractor-init"
    ],
    "scripts": {
        "post-install-cmd": [
            "@auto-scripts"
        ],
        "validate-monorepo": "monorepo-builder validate"
    }
}
EOF;

        $composerArray = json_decode($messyComposerJson, true, 512, JSON_THROW_ON_ERROR);
        $composerJson = ComposerJson::fromArray($composerArray);
        $sortedArray = $composerJson->getJsonArray();

        $expectedOrder = PropertySorter::SORTED_KEYS;
        $expectedKeys = array_values(array_intersect($expectedOrder, array_keys($sortedArray)));

        self::assertSame($expectedKeys, array_keys($sortedArray));
    }

    #[Test]
    public function movePackageToRequireDev(): void
    {
        $composerJson = new ComposerJson();
        $composerJson->addRequiredPackage('symfony/console', '^5.5');
        $composerJson->addRequiredDevPackage('symfony/http-kernel', '^5.5');
        $composerJson->movePackageToRequireDev('symfony/console');

        self::assertSame([
            'symfony/http-kernel' => '^5.5',
            'symfony/console' => '^5.5',
        ], $composerJson->getRequireDev());
    }

    #[Test]
    public function replacePackage(): void
    {
        $composerJson = new ComposerJson();
        $composerJson->addRequiredPackage('symfony/console', '^5.5');
        $composerJson->replacePackage('symfony/console', 'symfony/http-kernel', '^5.0');

        self::assertSame([
            'symfony/http-kernel' => '^5.0',
        ], $composerJson->getRequire());
    }
}

<?php

declare(strict_types=1);

namespace SimonSchaufi\ComposerJsonManipulator\Tests\Helpers;

use SimonSchaufi\ComposerJsonManipulator\Helpers\PackageSorter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PackageSorterTest extends TestCase
{
    private PackageSorter $packageSorter;

    protected function setUp(): void
    {
        $this->packageSorter = new PackageSorter();
    }

    /**
     * @return \Iterator<array<int, array<string, string>>>
     */
    public static function provideData(): \Iterator
    {
        yield [
            [
                'symfony/console' => '^5.2',
                'php' => '^8.0',
                'ext-json' => '*',
            ],
            [
                'php' => '^8.0',
                'ext-json' => '*',
                'symfony/console' => '^5.2',
            ],
        ];
    }

    /**
     * @param array<string, string> $packages
     * @param array<string, string> $expectedSortedPackages
     */
    #[Test]
    #[DataProvider('provideData')]
    public function sortPackages(array $packages, array $expectedSortedPackages): void
    {
        $sortedPackages = $this->packageSorter->sortPackages($packages);
        $this->assertSame($expectedSortedPackages, $sortedPackages);
    }
}

<?php

declare(strict_types=1);

namespace SimonSchaufi\ComposerJsonManipulator\Helpers;

final class PropertySorter
{
    /**
     * @var string[]
     */
    public const SORTED_KEYS = [
        Section::NAME,
        Section::DESCRIPTION,
        Section::LICENSE,
        Section::TYPE,
        Section::VERSION,
        Section::KEYWORDS,
        Section::AUTHORS,
        Section::HOMEPAGE,
        Section::REQUIRE,
        Section::REQUIRE_DEV,
        Section::REPLACE,
        Section::CONFLICT,
        Section::PROVIDE,
        Section::SUGGEST,
        Section::REPOSITORIES,
        Section::MINIMUM_STABILITY,
        Section::PREFER_STABLE,
        Section::AUTOLOAD,
        Section::AUTOLOAD_DEV,
        Section::BIN,
        Section::CONFIG,
        Section::EXTRA,
        Section::SCRIPTS,
        Section::SCRIPTS_DESCRIPTIONS,
    ];

    /**
     * sort item by prescribed key order
     *
     * @see https://www.designcise.com/web/tutorial/how-to-sort-an-array-by-keys-based-on-order-in-a-secondary-array-in-php
     * @param array<string, mixed> $contentItems
     * @param string[] $orderedVisibleItems
     * @return array<string, mixed>
     */
    public function sortItemsByOrderedListOfKeys(array $contentItems, array $orderedVisibleItems): array
    {
        uksort($contentItems, function (string $firstContentItem, string $secondContentItem) use (
            $orderedVisibleItems
        ): int {
            $firstItemPosition = $this->findPosition($firstContentItem, $orderedVisibleItems);
            $secondItemPosition = $this->findPosition($secondContentItem, $orderedVisibleItems);

            if ($firstItemPosition === false && $secondItemPosition === false) {
                return 0;
            }

            if ($firstItemPosition === false) {
                // new item, put in the back
                return 1;
            }

            if ($secondItemPosition === false) {
                // new item, put in the back
                return -1;
            }

            return $firstItemPosition <=> $secondItemPosition;
        });

        return $contentItems;
    }

    /**
     * @param array<string, mixed> $values
     * @return array<string, mixed>
     */
    public function sortProperties(array $values): array
    {
        return $this->sortItemsByOrderedListOfKeys($values, self::SORTED_KEYS);
    }

    /**
     * @param string[] $items
     */
    private function findPosition(string $key, array $items): int|string|bool
    {
        return array_search($key, $items, true);
    }
}

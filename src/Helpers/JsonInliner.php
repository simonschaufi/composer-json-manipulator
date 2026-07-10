<?php

declare(strict_types=1);

namespace SimonSchaufi\ComposerJsonManipulator\Helpers;

final class JsonInliner
{
    /**
     * @var string
     * @see https://regex101.com/r/jhWo9g/1
     */
    private const SPACE_REGEX = '#\s+#';

    /**
     * @param array<int, string> $inlineSections
     */
    public function inlineSections(string $jsonContent, array $inlineSections = ['keywords']): string
    {
        foreach ($inlineSections as $inlineSection) {
            $pattern = '#("' . preg_quote((string) $inlineSection, '#') . '": )\[(.*?)\](,)#ms';

            $jsonContent = (string) preg_replace_callback($pattern, static function (array $match): string {
                $inlined = (string) preg_replace(self::SPACE_REGEX, ' ', $match[2]);
                $inlined = trim($inlined);
                $inlined = '[' . $inlined . ']';
                return $match[1] . $inlined . $match[3];
            }, (string) $jsonContent);
        }

        return $jsonContent;
    }
}

<?php

declare(strict_types=1);

namespace SimonSchaufi\ComposerJsonManipulator\Tests\ComposerJsonSchemaValidation;

use SimonSchaufi\ComposerJsonManipulator\ComposerJson;
use SimonSchaufi\ComposerJsonManipulator\Helpers\Section;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ComposerJsonSchemaValidationTest extends TestCase
{
    #[Test]
    public function checkEmptyKeysAreRemoved(): void
    {
        $sourceJsonPath = __DIR__ . '/Source/symfony-website_skeleton-composer.json';
        $targetJsonPath = sys_get_temp_dir() . '/composer_json_manipulator_test_schema_validation.json';

        $cj = ComposerJson::fromFile($sourceJsonPath);
        $cj->save($targetJsonPath);

        $sourceJson = json_decode((string) file_get_contents($sourceJsonPath), true, 512, JSON_THROW_ON_ERROR);
        $targetJson = json_decode((string) file_get_contents($targetJsonPath), true, 512, JSON_THROW_ON_ERROR);

        /*
         * Check empty keys are present in "source" but not in "target"
         */
        $this->assertArrayHasKey(Section::REQUIRE_DEV, $sourceJson);
        $this->assertArrayHasKey('auto-scripts', $sourceJson['scripts']);
        $this->assertArrayNotHasKey(Section::REQUIRE_DEV, $targetJson);
        $this->assertArrayNotHasKey('auto-scripts', $targetJson['scripts']);
    }
}

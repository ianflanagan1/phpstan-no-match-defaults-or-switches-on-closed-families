<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies\Tests;

use IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies\NoMatchDefaultsOnClosedFamiliesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoMatchDefaultsOnClosedFamiliesRule>
 */
final class NoMatchDefaultsOnClosedFamiliesRuleTest extends RuleTestCase
{
    public function test_a_default_arm_in_a_match_on_a_closed_family_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/reported.php'], [
            self::matchDefault('an enum', 11),
            self::matchDefault('an enum', 20),
            self::matchDefault('an enum', 28),
            self::matchDefault('a sealed type', 36),
            self::matchDefault('a sealed type', 45),
            self::matchDefault('a union of final classes', 53),
        ]);
    }

    public function test_a_match_with_no_default_or_on_an_open_type_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed.php'], []);
    }

    /**
     * @return array{string, int, string}
     */
    private static function matchDefault(string $family, int $line): array
    {
        return [
            "This match on {$family} has a default arm, so it takes a variant added later without anyone deciding what to do with it.",
            $line,
            "Name each variant, listing those that share a branch in one arm, and take the default off. Where an arm tests something else too, test that inside the variant's arm.",
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoMatchDefaultsOnClosedFamiliesRule::class);
    }
}

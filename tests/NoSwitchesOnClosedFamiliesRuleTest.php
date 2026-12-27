<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies\Tests;

use IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies\NoSwitchesOnClosedFamiliesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoSwitchesOnClosedFamiliesRule>
 */
final class NoSwitchesOnClosedFamiliesRuleTest extends RuleTestCase
{
    public function test_a_switch_on_a_closed_family_is_reported(): void
    {
        $tip = 'Use a match with an arm for each variant and no default.';

        $this->analyse([__DIR__ . '/data/reported.php'], [
            ["This switch branches on an enum, and PHPStan doesn't check that a switch handles every variant.", 59, $tip],
            ["This switch branches on a sealed type, and PHPStan doesn't check that a switch handles every variant.", 69, $tip],
        ]);
    }

    public function test_a_switch_on_an_open_type_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoSwitchesOnClosedFamiliesRule::class);
    }
}

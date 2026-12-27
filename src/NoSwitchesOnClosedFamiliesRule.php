<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\Switch_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports a switch on a closed family. PHPStan checks that a match handles every variant, and
 * doesn't check a switch.
 *
 * @implements Rule<Switch_>
 */
final readonly class NoSwitchesOnClosedFamiliesRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return Switch_::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $conditions = [];

        foreach ($node->cases as $case) {
            if ($case->cond !== null) {
                $conditions[] = $case->cond;
            }
        }

        $family = ClosedFamily::branchedOn($node->cond, $conditions, $scope);

        if ($family === null) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'This switch branches on %s, and PHPStan doesn\'t check that a switch handles every variant.',
                $family,
            ))
                ->identifier('noMatchDefaultsOrSwitchesOnClosedFamilies.switch')
                ->tip('Use a match with an arm for each variant and no default.')
                ->build(),
        ];
    }
}

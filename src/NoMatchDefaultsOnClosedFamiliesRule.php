<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\Match_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports the default arm of a match on a closed family. PHPStan reports a match with no default
 * that leaves out a variant, so without one, adding a variant shows each match to change.
 *
 * @implements Rule<Match_>
 */
final readonly class NoMatchDefaultsOnClosedFamiliesRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return Match_::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $defaultLine = null;
        $conditions = [];

        foreach ($node->arms as $arm) {
            if ($arm->conds === null) {
                $defaultLine = $arm->getStartLine();
            } else {
                array_push($conditions, ...$arm->conds);
            }
        }

        $family = $defaultLine === null ? null : ClosedFamily::branchedOn($node->cond, $conditions, $scope);

        if ($defaultLine === null || $family === null) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'This match on %s has a default arm, so it takes a variant added later without anyone deciding what to do with it.',
                $family,
            ))
                ->identifier('noMatchDefaultsOrSwitchesOnClosedFamilies.matchDefault')
                ->line($defaultLine)
                ->tip('Name each variant, listing those that share a branch in one arm, and take the default off. Where an arm tests something else too, test that inside the variant\'s arm.')
                ->build(),
        ];
    }
}

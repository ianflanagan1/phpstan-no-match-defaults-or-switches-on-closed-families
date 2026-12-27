<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies;

use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\Instanceof_;
use PHPStan\Analyser\Scope;
use PHPStan\Type\NeverType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/**
 * A closed family is a type whose every variant PHPStan knows: an enum, a type with a
 * phpstan-sealed tag, or a union of final classes
 */
final readonly class ClosedFamily
{
    private function __construct()
    {
    }

    /**
     * What a match or switch branches on, as its message names it, or null where that is no closed
     * family
     *
     * @param list<Expr> $conditions every arm's conditions
     */
    public static function branchedOn(Expr $subject, array $conditions, Scope $scope): ?string
    {
        if (self::isEnum($scope->getType($subject))) {
            return 'an enum';
        }

        foreach ($conditions as $condition) {
            $family = match (true) {
                $condition instanceof Instanceof_ => self::testedByInstanceof($scope->getType($condition->expr)),
                $condition instanceof Identical => self::isEnum($scope->getType($condition->left))
                    && self::isEnum($scope->getType($condition->right)) ? 'an enum' : null,
                default => null,
            };

            if ($family !== null) {
                return $family;
            }
        }

        return null;
    }

    private static function testedByInstanceof(Type $type): ?string
    {
        if (self::isEnum($type)) {
            return 'an enum';
        }

        $present = TypeCombinator::removeNull($type);
        $classes = $present->getObjectClassReflections();
        $areFinal = true;

        foreach ($classes as $class) {
            if ($class->getSealedTags() !== []) {
                return 'a sealed type';
            }

            $areFinal = $areFinal && ($class->isFinalByKeyword() || $class->isEnum());
        }

        return $areFinal && count($classes) > 1 && $present->isObject()->yes() ? 'a union of final classes' : null;
    }

    private static function isEnum(Type $type): bool
    {
        $present = TypeCombinator::removeNull($type);

        return !$present instanceof NeverType && $present->isEnum()->yes();
    }
}

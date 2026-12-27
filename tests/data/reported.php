<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies\Tests\data;

function enumMatch(Suit $suit): int
{
    return match ($suit) {
        Suit::Hearts => 1,
        default => 2, // reported: an enum
    };
}

function nullableEnumMatch(?Suit $suit): int
{
    return match ($suit) {
        Suit::Hearts => 1,
        null => 0,
        default => 2, // reported: an enum
    };
}

function enumCompared(Suit $suit): int
{
    return match (true) {
        $suit === Suit::Hearts => 1,
        default => 2, // reported: an enum
    };
}

function sealedMatch(Shape $shape): int
{
    return match (true) {
        $shape instanceof Circle => 1,
        default => 2, // reported: a sealed type
    };
}

function sealedMatchWithAnotherTest(?Shape $shape, int $size): int
{
    return match (true) {
        $size > 3 => 0,
        $shape instanceof Circle => 1,
        default => 2, // reported: a sealed type
    };
}

function unionOfFinals(Paid|Refused $result): int
{
    return match (true) {
        $result instanceof Paid => 1,
        default => 2, // reported: a union of final classes
    };
}

function enumSwitch(Suit $suit): int
{
    switch ($suit) { // reported: an enum
        case Suit::Hearts:
            return 1;
        default:
            return 2;
    }
}

function sealedSwitch(Shape $shape): int
{
    switch (true) { // reported: a sealed type
        case $shape instanceof Circle:
            return 1;
        case $shape instanceof Square:
            return 2;
    }

    return 3;
}

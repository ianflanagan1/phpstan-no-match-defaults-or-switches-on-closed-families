<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies\Tests\data;

function everyCase(Suit $suit): int
{
    return match ($suit) {
        Suit::Hearts => 1,
        Suit::Spades, Suit::Clubs => 2,
    };
}

function everyVariant(Shape $shape): int
{
    return match (true) {
        $shape instanceof Circle => 1,
        $shape instanceof Square => 2,
    };
}

function openText(string $text): int
{
    return match ($text) {
        'hearts' => 1,
        default => 2,
    };
}

function openInterface(Port $port): int
{
    return match (true) {
        $port instanceof FileOrders => 1,
        default => 2,
    };
}

function anything(mixed $value): int
{
    return match (true) {
        $value instanceof Circle => 1,
        default => 2,
    };
}

function finalOrText(Paid|Refused|string $value): int
{
    return match (true) {
        $value instanceof Paid => 1,
        default => 2,
    };
}

function range(int $size): int
{
    return match (true) {
        $size === 3 => 1,
        default => 2,
    };
}

function switchOnText(string $text): int
{
    switch ($text) {
        case 'hearts':
            return 1;
        default:
            return 2;
    }
}

<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMatchDefaultsOrSwitchesOnClosedFamilies\Tests\data;

enum Suit
{
    case Hearts;
    case Spades;
    case Clubs;
}

/**
 * @phpstan-sealed Circle|Square
 */
interface Shape
{
}

final readonly class Circle implements Shape
{
}

final readonly class Square implements Shape
{
}

final readonly class Paid
{
}

final readonly class Refused
{
}

interface Port
{
}

final readonly class FileOrders implements Port
{
}

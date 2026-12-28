# phpstan-no-match-defaults-or-switches-on-closed-families

Two PHPStan rules that report a default arm in a `match` on a closed family, and a `switch` on one. A closed family is a type whose every variant PHPStan knows. PHPStan reports a `match` that leaves out a variant, but only when it has no default, and never checks a `switch`. So with these rules, adding a variant makes PHPStan show each place that must handle it.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-match-defaults-or-switches-on-closed-families
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-match-defaults-or-switches-on-closed-families/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

| Identifier | Reports | Fix |
|---|---|---|
| `noMatchDefaultsOrSwitchesOnClosedFamilies.matchDefault` | The default arm of a `match` on a closed family | Name each variant, listing those that share a branch in one arm |
| `noMatchDefaultsOrSwitchesOnClosedFamilies.switch` | A `switch` on a closed family, with a default or not | Use a `match` with an arm for each variant and no default |

A `match` or `switch` is on a closed family when its subject is an enum, or when one of its conditions tests one:

- `$x instanceof A`, where the type of `$x` is an enum, has a `@phpstan-sealed` tag, or is a union of two or more final classes and nothing else but null
- `$x === Suit::Hearts`, where both sides are enums

Null beside the family makes no difference.

```php
return match (true) {
    $shape instanceof Circle => 1,
    default => 2,                    // reported, where Shape is sealed
};

return match ($currencyCode) {
    'GBP' => 2,
    default => 0,                    // allowed: a string is an open set
};
```

A `match (true)` that tests a closed family in one arm and something else in another is reported too. Test the other thing inside the variant's arm.

## What it doesn't reach

A `match` on a class name (`match ($shape::class)`), and a chain of `if` and `elseif`.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT

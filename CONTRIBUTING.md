# Contributing to Extra Modifiers

Thanks for helping. Bug reports, ideas and pull requests are all welcome. For a new modifier, opening an issue first is a good way to agree the name and behaviour before you write code.

## Principles

1. **Safe by default.** A modifier's default behaviour must never make a template less safe. Looser behaviour is an opt-in parameter, and the README says what it costs.
2. **Guards reject, they don't reshape.** A guard outputs the value when it passes and the `default` parameter when it doesn't. Never strip characters to make a bad value pass: `54247'--` must not become `54247`.
3. **Formatters leave markup alone.** Change text only; keep HTML tags, entities and `{variables}` intact (`Text::mapText()` does this).
4. **General-purpose.** Modifiers should be useful on any site, not tied to one project or add-on.
5. **Don't duplicate EE core.** Core already has `attr_safe`, `censor`, `currency`, `decrypt`, `encrypt`, `form_prep`, `json`, `length`, `limit`, `number_format`, `ordinal`, `raw_content`, `replace`, `rot13`, `spellout`, `trim`, `url`, `url_decode`, `url_encode` and `url_slug`. A core modifier also wins over an add-on one with the same name.

## Adding a modifier

1. **Pick a name.** EE loads `Ignetic\ExtraModifiers\Modifiers\` + `ucfirst(name)`, so the name must be lower case letters, digits and underscores, and must be a valid PHP class name once its first letter is uppercased. That rules out PHP's reserved words, including:
   - type names: `int`, `float`, `bool`, `string`, `mixed`, `void`, `never`, `iterable`, `object`, `null`, `true`, `false`
   - keywords: `default`, `list`, `match`, `case`, `print`, `echo`, `empty`, `isset`, `array`, `new`, `class`, `function`, `include`, `require`, `and`, `or`, `xor`, `static`, `global`, `clone`, `exit`, `die`, `eval`, and the rest of [PHP's list](https://www.php.net/manual/en/reserved.keywords.php)
2. **Write the class** in `extra_modifiers/Modifiers/Your_name.php`:
   - a guard extends `Library\Guard` and implements `check($value, array $params)`, returning the output or `null` to fail. The base class handles `default`, `min_length`, `max_length`, entity decoding and trimming.
   - a formatter extends `Library\Formatter` (or `Library\CaseFormatter`) and implements `format($value, array $params)`.
   - start with a doc comment: what it does, examples, parameters.
3. **Register it** in the `modifiers` list in `extra_modifiers/addon.setup.php`.
4. **Test it** in `tests/`: what passes, what fails (especially hostile input: quotes, encoded quotes, braces, newlines, invalid UTF-8), and each parameter. Run `composer test`.
5. **Document it** in `README.md` (a section with examples and a parameter table, plus a row in the contents table) and under `## [Unreleased]` in `CHANGELOG.md`.

`tests/RegistrationTest.php` checks that every registered name resolves to a class, doesn't clash with core, and has a README section.

## Code style

- PHP 7.4 compatible: no union types, `match`, named arguments or other PHP 8-only syntax.
- PSR-12 layout, `array()` or `[]` consistently within a file.
- Use the `Text` helpers for multibyte-safe string handling.

## Releases

Maintainers follow [Semantic Versioning](https://semver.org/): new modifiers or parameters are a minor release, fixes are a patch, and changing an existing modifier's default output is a major release. Each release bumps the version in `addon.setup.php`, moves `[Unreleased]` in `CHANGELOG.md` to the new version, and gets a `vX.Y.Z` tag and a GitHub release.

# Changelog

All notable changes to this add-on are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/).

## [1.1.0] — 2026-11-30

### Added
- `:email` guard: strict by default (output safe in quoted SQL and HTML attributes; addresses
  with an apostrophe get the fallback); `rfc="yes"` uses PHP's full validator instead, with
  HTML-encoded output.
- `:not_empty` guard (also `:has_content`): outputs the value only when it has visible content,
  treating whitespace, `&nbsp;`, empty tags and comments as empty; `html` and `allow` parameters.
- `:fallback`: the value, or the `value` parameter when it is empty or whitespace.
- Case formatters `:lowercase`, `:uppercase`, `:ucfirst`, `:title_case` (`force`, `small_words`)
  and `:sentence_case` (`force`). They handle non-Latin letters and leave HTML tags, entities and
  `{variables}` untouched.
- `min_length` and `max_length` parameters on every guard, including `:integer`.
- PHPUnit tests that run without ExpressionEngine, GitHub Actions CI on PHP 7.4–8.4,
  CONTRIBUTING.md and issue and pull request templates.

### Changed
- README: Known issues section on an EE parser bug with variables whose name starts with
  another variable's name.
- Minimum ExpressionEngine version stated as 7.3, the release that added add-on modifiers.
- Shared base classes (`Library/`) for guards and formatters.
- `:integer`: a `min` or `max` longer than 18 digits is now ignored like any other invalid bound.

## [1.0.0] — 2026-11-30

### Added
- `:integer` modifier: outputs the value only when the whole of it is a whole number, else a
  fallback (`default`); `unsigned`, `min` and `max` parameters; decodes HTML entities and trims
  before checking; also available as `:extra_modifiers_integer`.

[1.1.0]: https://github.com/ignetic/ee-extra-modifiers/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/ignetic/ee-extra-modifiers/releases/tag/v1.0.0

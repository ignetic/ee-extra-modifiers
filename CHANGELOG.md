# Changelog

All notable changes to this add-on are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/).

## [Unreleased]

### Fixed
- README: an `{if}` doesn't stop tags inside it from running when an embed parameter wasn't
  passed at all (only when it was passed, even empty). The `:integer`, `:one_of_list` and
  "Using guards safely" examples now say to always pass the parameter.

## [1.5.0] — 2026-11-30

### Added
- `:word_limit` (`words`, `end`) and `:word_count` (`per_minute` for reading time); both ignore
  HTML tags.
- `:substr` (`start`, `length`): character-based, entities count as one character.
- `:highlight`: marks search words in text only (`phrase`, `exact`, `min_letters`, `tag`, `class`).
- `:nl2br`: escapes plain text first (`escape="no"` for HTML), `xhtml`.
- `:external_links`: `target`, `rel` (merged) and `class` on links to other hosts; `domains`.
- `:encode_email`: addresses in text and `mailto:` links as entities; `link` to link plain addresses.
- `:pad` (`length`, `char`, `side`), `:roman` (`lowercase`), `:hash` (`algo`, `trim`, `lowercase`,
  `length`).
- `:base64_encode` and `:base64_decode` (`url_safe`; decoded output escaped unless `raw="yes"`).

### Changed
- `Strip_tags::strip()` is shared with `:word_limit` and `:word_count`.

## [1.4.0] — 2026-11-30

### Added
- `:safe_url` guard: `http`/`https` URLs only (`schemes`), no user info, no protocol-relative
  or backslash tricks, no characters that need encoding; `relative`, `domains` (with `*.`).
- `:uuid` guard (lower-case output; `version`).
- `:hex_color` guard (`#`-prefixed lower-case output; `alpha`, `hash`).
- `:ip` guard (`version`, `public`).
- `:charset` guard: `allow` classes (`alpha`, `digits`, `alnum`, `space`, `dash`, `underscore`,
  `dot`, `comma`), `extra` characters, `unicode`.
- `:base64` guard: valid base64 passed through (`url_safe`).
- `:yes_no` guard: yes/no words to `yes`/`no` (`true`, `false` to change the words).
- `:is_true` and `:is_false` guards: `yes` (or `output`) when the value is a yes or no word.

## [1.3.0] — 2026-11-30

### Added
- `:one_of_list` guard: several choices, each of which must be in `values`, output as written
  in the list; `separator`, `values_separator`, `output_separator`, `quote`, `invalid="drop"`,
  `max_items`, `unique`, `case_sensitive`.
- `:random` formatter: picks one item (or `count` items, without repeats) from a list in the
  variable; `separator`, `output_separator`, `quote`.
- `quote="single"` / `quote="double"` on `:integer_list`.
- `values_separator` on `:one_of`, so the allowed values can be comma-separated.
- `output_separator` decodes HTML entities, because EE trims parameter values: write
  `",&#32;"` for a comma and a space.
- README: a "Parameters" section (trimming, and parameters in chains).

### Fixed
- README "Using guards safely": an `{if}` around a tag doesn't stop the tag running when the
  condition uses a missing add-on variable such as Mo' Variables' `{get:…}`; the query still runs
  with the unparsed text and errors. The advice is now to pass request values into an embed
  parameter and guard them there. The `{if}` wrap is still right for embed parameters, which
  EE removes early. The `:one_of` and `:one_of_list` examples are updated to match.

## [1.2.0] — 2026-11-30

### Added
- `:one_of` guard: the value only if it is in a `values` list, output as written in the list
  (case-insensitive by default; `case_sensitive`). For SQL `ORDER BY` columns and directions.
- `:integer_list` guard: lists of whole numbers for SQL `IN ()` and `entry_id=` parameters;
  `separator`, `output_separator`, `invalid="drop"`, `max_items`, `unique`, and `unsigned`,
  `min`, `max` per item. One bad item rejects the list by default.
- `:decimal` guard: decimal numbers with `unsigned`, `places` and exact `min`/`max`.
- `:slug` guard: letters, digits, hyphens and underscores only; `lowercase`, `dots`.
- `:date` guard: real dates in `input_format` (default `Y-m-d`), optional `output_format`,
  `min`/`max` (or `today`).
- `:strip_tags` formatter: removes tags but keeps text after a bare `<`, drops script and style
  contents, turns block tags into spaces; `allow` (attributes removed unless `keep_attributes`),
  `collapse`.

- README: "Using guards safely" section. A variable that doesn't exist never reaches a modifier,
  so `default` isn't applied (wrap the tag in `{if}`, or pass embed parameters even when empty).
  EE ignores `entry_id=""`, `entry_id="0"` and `url_title=""` (use `default="-1"` for `entry_id`).

### Changed
- `:integer`'s check is now a shared `Integer::parse()`, used by `:integer_list`.
- README examples for `:integer`, `:one_of` and `:slug` now wrap the tag in `{if}`.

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

[1.5.0]: https://github.com/ignetic/ee-extra-modifiers/compare/v1.4.0...v1.5.0
[1.4.0]: https://github.com/ignetic/ee-extra-modifiers/compare/v1.3.0...v1.4.0
[1.3.0]: https://github.com/ignetic/ee-extra-modifiers/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/ignetic/ee-extra-modifiers/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/ignetic/ee-extra-modifiers/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/ignetic/ee-extra-modifiers/releases/tag/v1.0.0

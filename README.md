# Extra Modifiers for ExpressionEngine

Free, open-source variable modifiers for ExpressionEngine 7.3+. They work on any template variable: custom fields, embed parameters, `{segment_N}`, and early-parsed variables from other add-ons such as Mo' Variables' `{get:...}`. Like EE's own modifiers, they chain: `{title:strip_tags:title_case}`.

There are two kinds:

- **Guards** output a value only when it passes a check, and otherwise a fallback. They reject rather than reshape: `54247' UNION SELECT 1--` is not a whole number, so `:integer` gives the fallback, not `542471`. Use them on values from the request or from editors before they reach SQL, URLs, attributes or tag parameters.
- **Formatters** change how text reads, such as its case. They leave HTML tags, entities and `{variables}` alone.

Contributions are welcome: see [CONTRIBUTING.md](CONTRIBUTING.md), or open an issue.

## Installation

1. Copy the `extra_modifiers` folder into `system/user/addons/`.
2. That's it. ExpressionEngine registers add-on modifiers for every add-on folder it finds, so there is no install step and nothing to configure.

Each modifier is also available with the add-on's prefix, such as `:extra_modifiers_integer`. If another add-on registers a modifier with the same name, the bare name may run that add-on's version; the prefixed name always runs this one.

## Contents

| Guards | Formatters |
| --- | --- |
| [`:integer`](#integer) whole numbers | [`:lowercase`](#lowercase-and-uppercase) |
| [`:email`](#email) email addresses | [`:uppercase`](#lowercase-and-uppercase) |
| [`:not_empty`](#not_empty) visible content (also `:has_content`) | [`:ucfirst`](#ucfirst) |
| [`:fallback`](#fallback) a value for empty values | [`:title_case`](#title_case) |
| | [`:sentence_case`](#sentence_case) |

## Guards

Every guard decodes HTML entities and trims surrounding whitespace before checking, because some add-ons hand values over already encoded (a quote as `&#039;`). Judging the decoded value means an encoded quote is rejected, not stripped into extra digits.

Every guard accepts these parameters:

| Parameter | Default | Effect |
| --- | --- | --- |
| `default` | empty | Output when the value fails |
| `min_length` | none | Fewer characters than this fails |
| `max_length` | none | More characters than this fails |

Because the fallback is empty unless set, guards work in conditionals: `{if "{get:id:integer}"}…{/if}`.

### `:integer`

Outputs the value only when the **whole** of it is a whole number.

```
{get:id:integer}                                  54247, or nothing
{embed:entry_id:integer default="0"}              54247, or 0
{segment_3:integer unsigned="yes"}                no negative numbers
{get:page:integer min="1" max="500" default="1"}  1 to 500, else 1
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `unsigned` | no | `yes` rejects negative numbers |
| `min`, `max` | none | Inclusive range. A `min` or `max` that isn't itself a whole number is ignored |

- The output is normalised: a leading `+` and leading zeros are dropped (` 007 ` gives `7`).
- Only the digits 0–9 count; other scripts' digits, decimals, `1e5` and `0x1A` give the fallback.
- Without `min`, `max` or `max_length` there is no size limit: a 30-digit number passes. Add `max_length="10"` or a range if that matters.

#### Why: values in hand-written SQL

ExpressionEngine escapes values passed to its own tags' parameters, but `{exp:query sql="..."}` inserts variables as plain text. An embed parameter or request value that reaches SQL can close a quoted string:

```
{!-- Unsafe: ?entry_id=1' UNION SELECT ... breaks out of the quotes --}
{exp:query sql="SELECT title FROM exp_channel_titles WHERE entry_id = '{embed:entry_id}'"}

{!-- Safe: anything that isn't a whole number becomes 0, which matches nothing --}
{exp:query sql="SELECT title FROM exp_channel_titles WHERE entry_id = '{embed:entry_id:integer default="0"}'"}
```

Use it on early-parsed values (embed parameters, `{segment_N}`, Mo' Variables' `{get:...}`). A value produced by another tag, such as `{exp:request:get}`, is only resolved inside that tag's own output, so check it there.

### `:email`

Outputs the value only when it is an email address.

```
{get:email:email}
{exp:query sql="SELECT member_id FROM exp_members WHERE email = '{embed:email:email}'"}
<input type="email" name="email" value="{embed:email:email}">
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `rfc` | no | `yes` accepts every address PHP's validator accepts, including `o'neil@example.com`. The output is HTML-encoded (`o&apos;neil@example.com`, braces as `&#123;`), so it displays correctly and is safe in attributes, but **it is not a SQL guard**: escape it properly for SQL. |

By default the check is strict: letters, digits and `. _ % + -` before the `@`, and a domain of letters, digits and hyphens with at least one dot. That keeps out quotes, apostrophes, backslashes, spaces, angle brackets and braces, so the output is safe inside a quoted SQL string or an HTML attribute.

The trade-off: a valid address with an apostrophe, such as `o'neil@example.com`, gets the fallback. If you need those addresses, use `rfc="yes"`.

### `:not_empty`

Outputs the value only when it has visible content. Also available as `:has_content`.

A rich-text field an editor has cleared often still holds `<p>&nbsp;</p>` or `<p><br></p>`, which EE treats as content, so `{if body}` is true and an empty box appears. `:not_empty` treats as empty: whitespace (including `&nbsp;` and zero-width characters), empty tags and HTML comments. The value itself is output unchanged.

```
{if "{body:not_empty}"}<section>{body}</section>{/if}
{if "{body:not_empty}" == ""}<p>Coming soon.</p>{/if}
{summary:not_empty default="No summary yet"}
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `default` | empty | Output when the value is empty |
| `html` | yes | `no` doesn't strip tags; only whitespace and `&nbsp;` count as empty |
| `allow` | `img\|iframe\|video\|audio\|object\|embed\|svg\|canvas` | Tags that count as content on their own, so an image-only field isn't empty. `allow=""` means none |

### `:fallback`

Outputs the value, or the `value` parameter when it is empty or only whitespace (including `&nbsp;`). Markup is not stripped, so it suits plain-text fields and parameters; for rich text use `:not_empty` with `default`, or add `html="yes"`.

```
{embed:limit:fallback value="10"}
{meta_title:fallback value="{title}"}
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `value` | empty | Output when the value is empty (`default` also works) |
| `html` | no | `yes` also treats empty tags and comments as empty, like `:not_empty` |
| `allow` | as `:not_empty` | With `html="yes"`, tags that count as content on their own |

## Formatters

The case formatters handle accented and non-Latin letters (`éclair` gives `Éclair`). They change only text: HTML tags, entities and `{variables}` are left exactly as they are, so links, `&amp;` and `{filedir_1}` survive `:uppercase`.

### `:lowercase` and `:uppercase`

```
{title:lowercase}      "Café ÉCLAIR" gives "café éclair"
{title:uppercase}      "Fish &amp; chips" gives "FISH &amp; CHIPS"
```

### `:ucfirst`

Uppercases the first letter. Leading spaces, quotes and other punctuation are skipped; if the text starts with a digit, nothing changes.

```
{excerpt:ucfirst}                 "“hello world" gives "“Hello world"
{title:ucfirst force="yes"}       "HELLO World" gives "Hello world"
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `force` | no | `yes` lowercases the rest first |

### `:title_case`

Uppercases the first letter of each word. By default the rest of each word is left alone, so `UK` and `iPhone`'s later capitals survive. A word starts after a space, hyphen, dash, slash, or opening bracket or quote; apostrophes don't start a word (`o'neil` gives `O'neil`).

```
{title:title_case}                     "free UK delivery" gives "Free UK Delivery"
{title:title_case force="yes"}         "BIG SUMMER SALE" gives "Big Summer Sale"
{title:title_case small_words="yes"}   "the lord of the rings" gives "The Lord of the Rings"
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `force` | no | `yes` lowercases the text first |
| `small_words` | no | `yes` keeps a, an, and, as, at, but, by, for, from, in, into, nor, of, on, or, the, to, vs and with in lower case, except as the first word or after `: . ! ?` |

### `:sentence_case`

Lowercases the text, then uppercases the first letter of each sentence. A sentence starts at the beginning, after `.`, `!` or `?` followed by a space or line break, and at a paragraph, heading or list item.

```
{title:sentence_case}               "BIG NEWS. WE'RE OPEN!" gives "Big news. We're open!"
{body:sentence_case force="no"}     "hello. Visit the UK." gives "Hello. Visit the UK."
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `force` | yes | `no` keeps existing capitals and only fixes sentence starts |

Lowercasing loses the capitals in names, acronyms and "I"; use `force="no"` where that matters.

## Known issues

### Variables whose name starts with another variable's name (an EE bug)

In ExpressionEngine 7.5.28 and probably earlier, early-parsed variables with a modifier can get the wrong value when one variable's name starts with another's. With `{embed:body}` and `{embed:body2}` in the same template, `{embed:body2:not_empty}` may output `body`'s value instead.

This affects every modifier, EE's own included (`{embed:body2:limit characters="3"}` does the same), and any early-parsed variable: embed parameters, `{segment_1}` versus `{segment_10}`, layout variables and global variables. The cause is in EE's `LegacyParser::parseModifiedVariables()`: it looks for `{embed:body…}` and doesn't check that the name stops there.

It's reported to EE as [ExpressionEngine#5493](https://github.com/ExpressionEngine/ExpressionEngine/issues/5493), and it's still present in EE 7.6.0. Until EE fixes it, avoid giving early-parsed variables names that start with another variable's name when you use modifiers on them, for example `body_main` and `body_extra` rather than `body` and `body2`.

## Requirements

ExpressionEngine 7.3 or later (7.3.0 added add-on variable modifiers and chaining). PHP 7.4+, with the mbstring extension for non-Latin text.

## Development

```
composer install
composer test
```

The tests run without ExpressionEngine: `tests/stubs` stands in for EE's `ModifierInterface`. See [CONTRIBUTING.md](CONTRIBUTING.md) for adding a modifier.

## Licence

MIT. See [LICENSE](LICENSE).

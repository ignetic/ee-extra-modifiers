# Extra Modifiers for ExpressionEngine

Free, open-source variable modifiers for ExpressionEngine 7+. They work on any template variable: custom fields, embed parameters, `{segment_N}`, and early-parsed variables from other add-ons such as Mo' Variables' `{get:...}`.

Contributions are welcome: open an issue or a pull request.

## Installation

1. Copy the `extra_modifiers` folder into `system/user/addons/`.
2. That's it. ExpressionEngine registers add-on modifiers for every add-on folder it finds, so there is no install step and nothing to configure.

Each modifier is also available with the add-on's prefix (`:extra_modifiers_integer`), in case another add-on defines a modifier with the same name.

## Modifiers

### `:integer`

Outputs the value only when the **whole** of it is a whole number; otherwise outputs a fallback. It rejects rather than reshapes, so `54247' UNION SELECT 1--` gives the fallback, not `542471`.

```
{get:id:integer}                                  54247, or nothing
{embed:entry_id:integer default="0"}              54247, or 0
{segment_3:integer unsigned="yes"}                no negative numbers
{get:page:integer min="1" max="500" default="1"}  1 to 500, else 1
```

| Parameter | Default | Effect |
| --- | --- | --- |
| `default` | empty | Output when the value isn't a whole number, or is outside `min`/`max` |
| `unsigned` | no | `yes` rejects negative numbers |
| `min`, `max` | none | Inclusive range |

Details:

- HTML entities are decoded first and surrounding spaces trimmed. Some add-ons hand values over already encoded (a quote as `&#039;`); judging the decoded value means an encoded quote is rejected, not stripped into extra digits.
- The output is normalised: a leading `+` and leading zeros are dropped (` 007 ` gives `7`).
- Arrays and objects give the fallback.

#### Why: values in hand-written SQL

ExpressionEngine escapes values passed to its own tags' parameters, but `{exp:query sql="..."}` inserts variables as plain text. An embed parameter or request value that reaches SQL can close a quoted string:

```
{!-- Unsafe: ?entry_id=1' UNION SELECT ... breaks out of the quotes --}
{exp:query sql="SELECT title FROM exp_channel_titles WHERE entry_id = '{embed:entry_id}'"}

{!-- Safe: anything that isn't a whole number becomes 0, which matches nothing --}
{exp:query sql="SELECT title FROM exp_channel_titles WHERE entry_id = '{embed:entry_id:integer default="0"}'"}
```

Use it on early-parsed values (embed parameters, `{segment_N}`, Mo' Variables' `{get:...}`). A value produced by another tag, such as `{exp:request:get}`, is only resolved inside that tag's own output, so check it there.

## Requirements

ExpressionEngine 7 or later (add-on variable modifiers were introduced in EE 7). PHP 7.4+.

## Licence

MIT. See [LICENSE](LICENSE).

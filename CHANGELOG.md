# Changelog

All notable changes to this add-on are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/).

## [1.0.0] — 2026-11-30

### Added
- `:integer` modifier: outputs the value only when the whole of it is a whole number, else a
  fallback (`default`); `unsigned`, `min` and `max` parameters; decodes HTML entities and trims
  before checking; also available as `:extra_modifiers_integer`.

# Changelog

All notable changes to `sheets` will be documented in this file

## 1.12.5 - 2026-12-16

### Maintenance

- Convert the complete test suite to Pest 5 (#94), preserving all 45 tests and 118 assertions.
- Require PHP 8.4 or later and Laravel 13 to match the Pest 5 dependency stack. Support for older PHP and Laravel versions has been removed.
- Run CI on PHP 8.4, 8.5, and 8.6 with Laravel 13.

No runtime source changes are included in this release.

**Full changelog:** https://github.com/spatie/sheets/compare/1.12.4...1.12.5

## 1.12.4 - 2026-12-16

### Fixed

- Preserve dots in slugs when filenames or parent directories contain dots (#93).

Existing files such as `php-8.4-release.md` now produce `php-8.4-release` instead of the previously truncated `php-8`.

**Full changelog:** https://github.com/spatie/sheets/compare/1.12.3...1.12.4

## 1.12.3 - 2026-02-21

Support Laravel 13

## 1.12.2 - 2025-11-24

### What's Changed

* Update issue template by @AlexVanderbist in https://github.com/spatie/sheets/pull/83
* Added Symfony 8 support to all symfony/* packages. by @thecaliskan in https://github.com/spatie/sheets/pull/86

**Full Changelog**: https://github.com/spatie/sheets/compare/1.12.1...1.12.2

## 1.12.1 - 2025-02-14

### What's Changed

* Laravel 12.x Compatibility by @laravel-shift in https://github.com/spatie/sheets/pull/81

**Full Changelog**: https://github.com/spatie/sheets/compare/1.12.0...1.12.1

## 1.12.0 - 2024-03-02

### What's Changed

* Laravel 11.x Compatibility by @laravel-shift in https://github.com/spatie/sheets/pull/78

**Full Changelog**: https://github.com/spatie/sheets/compare/1.11.1...1.12.0

## 1.11.1 - 2024-02-22

### What's Changed

* Change convertToHtml() to convert() because convertToHtml() has been deprecated since commonmark 2.2. by @emergencyreports in https://github.com/spatie/sheets/pull/77

### New Contributors

* @emergencyreports made their first contribution in https://github.com/spatie/sheets/pull/77

**Full Changelog**: https://github.com/spatie/sheets/compare/1.11.0...1.11.1

## 1.11.0 - 2023-12-18

### What's Changed

* Update Default Sheet Class Path by @akr4m in https://github.com/spatie/sheets/pull/72
* Update README.md by @fsamapoor in https://github.com/spatie/sheets/pull/73
* Allow Symfony 7.x by @thecaliskan in https://github.com/spatie/sheets/pull/74

### New Contributors

* @akr4m made their first contribution in https://github.com/spatie/sheets/pull/72
* @fsamapoor made their first contribution in https://github.com/spatie/sheets/pull/73
* @thecaliskan made their first contribution in https://github.com/spatie/sheets/pull/74

**Full Changelog**: https://github.com/spatie/sheets/compare/1.10.0...1.11.0

## 1.10.0 - 2023-02-16

### What's Changed

- Laravel 10.x Compatibility by @laravel-shift in https://github.com/spatie/sheets/pull/71

### New Contributors

- @laravel-shift made their first contribution in https://github.com/spatie/sheets/pull/71

**Full Changelog**: https://github.com/spatie/sheets/compare/1.9.2...1.10.0

## 1.9.2 - 2023-02-01

**Full Changelog**: https://github.com/spatie/sheets/compare/1.9.1...1.9.2

## 1.9.1 - 2022-02-09

## What's Changed

- Update composer.json by @vladunguru in https://github.com/spatie/sheets/pull/68

## New Contributors

- @vladunguru made their first contribution in https://github.com/spatie/sheets/pull/68

**Full Changelog**: https://github.com/spatie/sheets/compare/1.9.0...1.9.1

## 1.9.0 - 2022-02-09

## What's Changed

- Add support for Laravel 9 by @mbabker in https://github.com/spatie/sheets/pull/69

## New Contributors

- @mbabker made their first contribution in https://github.com/spatie/sheets/pull/69

**Full Changelog**: https://github.com/spatie/sheets/compare/1.8.1...1.9.0

## 1.8.1 - 2022-01-20

- fix registration problem

## 1.8.0 - 2021-12-13

## What's Changed

- Add PHP 8.1 Support by @patinthehat in https://github.com/spatie/sheets/pull/66

## New Contributors

- @patinthehat made their first contribution in https://github.com/spatie/sheets/pull/66

**Full Changelog**: https://github.com/spatie/sheets/compare/1.7.2...1.7.3

## 1.7.2 - 2020-12-04

- add support for PHP 8

## 1.7.1 - 2020-09-08

- add support for Laravel 8

## 1.6.0 - 2020-06-26

- allow to directly pass the collection name into sheets()

## 1.5.1 - 2020-06-22

- Improve CommonMark interface bindings

## 1.5.0 - 2020-05-25

- Add Laravel 7 support

## 1.4.0 - 2020-10-07

- Add support for JSON and YAML files with `JsonParser` and `YamlParser`

## 1.3.1 - 2019-09-09

- Fixed `Str` import for Laravel 6

## 1.3.0 - 2019-09-03

- Add support for Laravel 6.0
- Allow `league/commonmark` versions 0.19 and 1.0

## 1.2.3 - 2019-02-27

- Add support for Laravel 5.8

## 1.2.2 - 2018-11-28

- Allow latest `league/commonmark` version

## 1.2.1 - 2018-09-04

- Add support for Laravel 5.7

## 1.2.0 - 2018-06-08

- Implement `Arrayable`, `Jsonable` & `JsonSerializable` on the `Sheet` class

## 1.1.0 - 2018-06-05

- Implement `ArrayAccess` on the `Sheet` class

## 1.0.0 - 2018-05-31

- First release

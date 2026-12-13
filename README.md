<p align="center">
  <img width=200px height=200px src="logo.svg" alt="Str2Name logo">
</p>

<h1 align="center">Convert strings to named formats</h1>

<div align="center">

[![GitHub Issues](https://img.shields.io/github/issues/AlexSkrypnyk/str2name.svg)](https://github.com/AlexSkrypnyk/str2name/issues)
[![GitHub Pull Requests](https://img.shields.io/github/issues-pr/AlexSkrypnyk/str2name.svg)](https://github.com/AlexSkrypnyk/str2name/pulls)
[![Test PHP](https://github.com/AlexSkrypnyk/str2name/actions/workflows/test-php.yml/badge.svg)](https://github.com/AlexSkrypnyk/str2name/actions/workflows/test-php.yml)
[![codecov](https://codecov.io/gh/AlexSkrypnyk/str2name/graph/badge.svg?token=7WEB1IXBYT)](https://codecov.io/gh/AlexSkrypnyk/str2name)
![GitHub release (latest by date)](https://img.shields.io/github/v/release/AlexSkrypnyk/str2name)
![LICENSE](https://img.shields.io/github/license/AlexSkrypnyk/str2name)
![Renovate](https://img.shields.io/badge/renovate-enabled-green?logo=renovatebot)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/AlexSkrypnyk/Str2Name/badge)](https://scorecard.dev/viewer/?uri=github.com/AlexSkrypnyk/Str2Name)
[![OpenSSF Best Practices](https://www.bestpractices.dev/projects/17601/badge)](https://www.bestpractices.dev/projects/17601)

</div>

---

`Str2Name` is a PHP class that converts a string into a naming format, such as a machine name, a CSS class or a PHP class name. It's a single file with no dependencies. `Str2NameUnicode` has the same methods and also transliterates accented letters, such as `é` to `e`.

## Features

- 9 generic formatters, such as `snake`, `camel` and `kebab`
- Converters between the generic formats, such as `snake2camel` and `cobol2pascal`
- Named formatters for real-world identifiers: machine names, constants, CSS classes and IDs, PHP names, domains and HTTP headers
- A strict and a raw variant for many named formatters
- Multibyte-safe, with the `mbstring` extension optional
- A configurable [replacement](#replacement-for-stripped-characters) for the characters a formatter strips
- [2 classes](#str2name-or-str2nameunicode) with the same methods: the smaller `Str2Name` and the transliterating `Str2NameUnicode`

## Installation

`Str2Name` needs PHP 8.3 or later. Install it with Composer:

```bash
composer require alexskrypnyk/str2name
```

To use `Str2Name` without Composer, download `Str2Name.php` from the [releases page](https://github.com/AlexSkrypnyk/str2name/releases). For transliteration, download `Str2NameUnicode.php` instead. Each file works on its own. [Verify a PHP release asset](SECURITY.md#verify-a-php-release-asset) shows how to check the download. Load the file with `require_once`, or register its directory for the namespace in your project's `composer.json`:

```json
{
    "autoload": {
        "psr-4": {
            "AlexSkrypnyk\\Str2Name\\": "path/to/directory/"
        }
    }
}
```

## Usage

Call each method statically on `Str2Name`:

```php
use AlexSkrypnyk\Str2Name\Str2Name;

echo Str2Name::machine('Hello World');        // hello_world
echo Str2Name::cssClass('Hero Banner');        // hero-banner
echo Str2Name::phpClass('user profile form');  // UserProfileForm
echo Str2Name::snake2camel('user_profile');    // userProfile
```

The tables after this section list every formatter and converter of `Str2Name`, each with an example input and its output.

### Strict and raw variants

Many named formatters come in 2 variants. The strict variant, such as `machine`, keeps ASCII letters, digits, `_`, `-` and the space. It writes the [replacement](#replacement-for-stripped-characters) in place of every other run of characters. `Str2NameUnicode` transliterates accented letters to ASCII before that step. The `Raw` variant, such as `machineRaw`, skips the step:

```php
echo Str2Name::machine('Café menu');         // caf_menu
echo Str2NameUnicode::machine('Café menu');  // cafe_menu
echo Str2Name::machineRaw('Café menu');      // café_menu
```

A `Raw` variant still replaces the characters its own format forbids. `cssClassRaw` and `cssIdRaw` both do.

### Optional arguments

`abbreviation` joins the first letter of each word, up to `$length` letters with a default of `2`. When splitting the input produces exactly 1 part, it returns the first `$length` characters of that part instead. Pass `$delimiters` to split words on characters other than the space:

```php
echo Str2Name::abbreviation('Hello Big World', 3);         // HBW
echo Str2Name::abbreviation('hello-big-world', 3, ['-']);  // hbw
```

`bool` returns `Yes` when the value is in its list of true values, and `No` otherwise. The default list is `'yes'`, `'true'`, `'1'`, `1`, `TRUE`, `'on'`, `'ok'`, `'y'` and `'Y'`. The match is exact, so `'YES'` returns `No`. Pass your own labels and list:

```php
echo Str2Name::bool('on');                       // Yes
echo Str2Name::bool(0, 'Enabled', 'Disabled');   // Disabled
echo Str2Name::bool('si', 'Yes', 'No', ['si']);  // Yes
```

### Lists

`fromList` splits a string into an array, trims each item and drops the empty ones. `toList` joins an array into a string, and its third argument adds a trailing delimiter. Both use a comma by default:

```php
Str2Name::fromList('a, b,,c');            // ['a', 'b', 'c']
Str2Name::toList(['a', 'b'], ';', TRUE);  // 'a;b;'
```

### Multibyte text

Both classes use the `mbstring` extension when it's available. Without `mbstring`, case conversion covers ASCII letters only, so `Str2Name::upper('élève')` returns `éLèVE`. The strict variants return the same result with or without `mbstring`, because their input is ASCII before its case changes. Install `mbstring` for full Unicode case conversion.

The helpers `mbStrtolower`, `mbStrtoupper`, `mbStrlen`, `mbSubstr` and `mbStrSplit` are public, so your own code can use the same `mbstring` detection.

### Replacement for stripped characters

A formatter writes a replacement in place of each run of characters it strips. The replacement is an empty string by default, so the characters disappear. Set it with `replacement()`, which accepts `''`, `-`, `_` or a space. Any other value throws an `InvalidArgumentException`. Call `replacement()` without an argument to read the current value:

```php
Str2Name::replacement('-');
echo Str2Name::machine('Café menu');  // caf__menu
```

The value applies to every later call on that class in the PHP process. `Str2Name` and `Str2NameUnicode` each keep their own.

A stripped run that contains a space, `-` or `_` keeps a word boundary, so it becomes `-` whatever the replacement. `host('my site')` returns `my-site`. A format that can't contain the replacement also writes `-` instead:

- With a space: `cssClassRaw`, `cssIdRaw`, `domain`, `host` and the `phpPackage*` formatters
- With `_`: `domain` and `host`

### Str2Name or Str2NameUnicode

`Str2Name` and `Str2NameUnicode` have the same methods, and they return the same output for ASCII input. `Str2NameUnicode` transliterates accented letters before the strict formatters and `domain` strip characters, so `Café` becomes `cafe` instead of `caf`. It also matches whole emoji sequences in `domain`.

`Str2Name.php` is about 35 KB and `Str2NameUnicode.php` about 58 KB, because the larger file holds the transliteration table and the emoji pattern. To switch between them, change the class name. Every call stays the same.

## Generic formatters

| Method | Conversion|
| --- | --- |
| `lower` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i am a__string-with sp@ce¥s 14 and 😀 unicode élève` |
| `upper` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I AM A__STRING-WITH SP@CE¥S 14 AND 😀 UNICODE ÉLÈVE` |
| `snake` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` |
| `camel` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `pascal` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `kebab` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` |
| `train` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` |
| `flat` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |
| `cobol` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` |

## Converters between generic formats

| Method | Conversion|
| --- | --- |
| `snake2camel` | `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` <br/> `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `snake2pascal` | `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `snake2kebab` | `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` <br/> `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` |
| `snake2train` | `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` <br/> `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` |
| `snake2flat` | `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |
| `snake2cobol` | `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` <br/> `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` |
| `camel2snake` | `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `i_am_a_string_with_sp@ce¥s_14_and😀_unicode_élève` |
| `camel2pascal` | `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `camel2kebab` | `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `i-am-a-string-with-sp@ce¥s-14-and😀-unicode-élève` |
| `camel2train` | `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `I-Am-A-String-With-Sp@ce¥s-14-And😀-Unicode-Élève` |
| `camel2flat` | `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |
| `camel2cobol` | `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `I-AM-A-STRING-WITH-SP@CE¥S-14-AND😀-UNICODE-ÉLÈVE` |
| `pascal2snake` | `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `i_am_a_string_with_sp@ce¥s_14_and😀_unicode_élève` |
| `pascal2camel` | `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `pascal2kebab` | `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `i-am-a-string-with-sp@ce¥s-14-and😀-unicode-élève` |
| `pascal2train` | `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `I-Am-A-String-With-Sp@ce¥s-14-And😀-Unicode-Élève` |
| `pascal2flat` | `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |
| `pascal2cobol` | `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` <br/> `I-AM-A-STRING-WITH-SP@CE¥S-14-AND😀-UNICODE-ÉLÈVE` |
| `kebab2snake` | `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` <br/> `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` |
| `kebab2camel` | `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` <br/> `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `kebab2pascal` | `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `kebab2train` | `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` <br/> `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` |
| `kebab2flat` | `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |
| `kebab2cobol` | `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` <br/> `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` |
| `train2snake` | `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` <br/> `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` |
| `train2camel` | `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` <br/> `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `train2pascal` | `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `train2kebab` | `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` <br/> `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` |
| `train2flat` | `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |
| `train2cobol` | `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` <br/> `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` |
| `cobol2snake` | `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` <br/> `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` |
| `cobol2camel` | `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` <br/> `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `cobol2pascal` | `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `cobol2kebab` | `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` <br/> `i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève` |
| `cobol2train` | `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` <br/> `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` |
| `cobol2flat` | `I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |

## Named formatters

| Method | Conversion|
| --- | --- |
| `abbreviation` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `Ia` |
| `bool` | `yes` <br/> `Yes` |
| `bool` | `false` <br/> `No` |
| `constant` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I_AM_A__STRING_WITH_SPCES_14_AND__UNICODE_LVE` |
| `constantRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I_AM_A__STRING_WITH_SP@CE¥S_14_AND_😀_UNICODE_ÉLÈVE` |
| `cssClass` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a__string-with-spces-14-and--unicode-lve` |
| `cssClassRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I-am-a__string-With-spce¥s-14-and--unicode-élève` |
| `cssId` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a-string-with-spces-14-and-unicode-lve` |
| `cssIdRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a-string-with-spces-14-and-unicode-lve` |
| `domain` | `https://www.I am a__string-With sp@ce¥s 14.and 😀 un/icode élève` <br/> `i-am-a--string-with-spces-14.and--un` |
| `filepath` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i_am_a__string_with_spces_14_and__unicode_lve` |
| `filepathRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` |
| `host` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a-string-with-spces-14-and-unicode-lve` |
| `httpHeader` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I-Am-A--String-With-Spces-14-And--Unicode-Lve` |
| `httpHeaderRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève` |
| `id` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `iamastringwithspces14andunicodelve` |
| `idRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `iamastringwithsp@ce¥s14and😀unicodeélève` |
| `idUpper` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `IAMASTRINGWITHSPCES14ANDUNICODELVE` |
| `idUpperRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `IAMASTRINGWITHSP@CE¥S14AND😀UNICODEÉLÈVE` |
| `initials` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `iaas` |
| `label` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I am a string With sp@ce¥s 14 and 😀 unicode élève` |
| `machine` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i_am_a__string_with_spces_14_and__unicode_lve` |
| `machineRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` |
| `phpClass` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `IamAStringWithSpces14AndUnicodeLve` |
| `phpClassRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `phpFunction` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i_am_a__string_with_spces_14_and__unicode_lve` |
| `phpFunctionRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève` |
| `phpMethod` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `iAmAStringWithSpces14AndUnicodeLve` |
| `phpMethodRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `iAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `phpNamespace` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `IAmAStringWithSpces14AndUnicodeLve` |
| `phpNamespaceRaw` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `IAmAStringWithSp@ce¥s14And😀UnicodeÉlève` |
| `phpPackage` | `I am a__string-W/ith sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a__string-w/ith-spces-14-and-unicode-lve` |
| `phpPackageName` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a__string-with-spces-14-and-unicode-lve` |
| `phpPackageNamespace` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `i-am-a__string-with-spces-14-and-unicode-lve` |
| `sentence` | `I am a__string-With sp@ce¥s 14 and 😀 unicode élève` <br/> `I am a string-with sp@ce¥s 14 and 😀 unicode élève` |

## Contribute

[`CONTRIBUTING.md`](CONTRIBUTING.md) lists the commands that install the dependencies and run the linters, tests and benchmarks. [`RELEASING.md`](RELEASING.md) lists the steps to release a version.

## Security

Every `Str2Name` method transforms the values passed to it and returns the result. The class reads no files, environment variables or network and runs no code from its input.

The generic formatters, the converters, `sentence`, `label`, `abbreviation` and most `*Raw` methods keep unicode, emoji and special characters from the input, and `bool` returns the strings passed to it. The other named formatters return only ASCII, but their output can still start with `-`. `domain`, `phpPackage`, `phpPackageNamespace` and `phpPackageName` keep `.` and can return a dot segment such as `..`, so validate their output before you build a file path from it. Escape every result for its destination, such as HTML, SQL or a shell command, as you would any untrusted string.

To report a vulnerability or verify a release, follow [`SECURITY.md`](SECURITY.md).

---
_This repository was created using the [Scaffold](https://getscaffold.dev/) project template_

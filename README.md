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

The tables after this section list every formatter and converter with an example input and the output of each class.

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

| Method | Input | `Str2Name` | `Str2NameUnicode` |
| --- | --- | --- | --- |
| `lower` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i am a__dog-cat s@c¥s 14 😀 été` | `i am a__dog-cat s@c¥s 14 😀 été` |
| `upper` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I AM A__DOG-CAT S@C¥S 14 😀 ÉTÉ` | `I AM A__DOG-CAT S@C¥S 14 😀 ÉTÉ` |
| `snake` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `camel` | `I am a__dog-Cat s@c¥s 14 😀 été` | `iAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` |
| `pascal` | `I am a__dog-Cat s@c¥s 14 😀 été` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `kebab` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `train` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `flat` | `I am a__dog-Cat s@c¥s 14 😀 été` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |
| `cobol` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |

## Converters between generic formats

| Method | Input | `Str2Name` | `Str2NameUnicode` |
| --- | --- | --- | --- |
| `snake2camel` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `iAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` |
| `snake2pascal` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `snake2kebab` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `snake2train` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `snake2flat` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |
| `snake2cobol` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| `camel2snake` | `iAmADogCatS@c¥s14😀Été` | `i_am_a_dog_cat_s@c¥s_14😀_été` | `i_am_a_dog_cat_s@c¥s_14😀_été` |
| `camel2pascal` | `iAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `camel2kebab` | `iAmADogCatS@c¥s14😀Été` | `i-am-a-dog-cat-s@c¥s-14😀-été` | `i-am-a-dog-cat-s@c¥s-14😀-été` |
| `camel2train` | `iAmADogCatS@c¥s14😀Été` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` |
| `camel2flat` | `iAmADogCatS@c¥s14😀Été` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |
| `camel2cobol` | `iAmADogCatS@c¥s14😀Été` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` |
| `pascal2snake` | `IAmADogCatS@c¥s14😀Été` | `i_am_a_dog_cat_s@c¥s_14😀_été` | `i_am_a_dog_cat_s@c¥s_14😀_été` |
| `pascal2camel` | `IAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` |
| `pascal2kebab` | `IAmADogCatS@c¥s14😀Été` | `i-am-a-dog-cat-s@c¥s-14😀-été` | `i-am-a-dog-cat-s@c¥s-14😀-été` |
| `pascal2train` | `IAmADogCatS@c¥s14😀Été` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` |
| `pascal2flat` | `IAmADogCatS@c¥s14😀Été` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |
| `pascal2cobol` | `IAmADogCatS@c¥s14😀Été` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` |
| `kebab2snake` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `kebab2camel` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `iAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` |
| `kebab2pascal` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `kebab2train` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `kebab2flat` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |
| `kebab2cobol` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| `train2snake` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `train2camel` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `iAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` |
| `train2pascal` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `train2kebab` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `train2flat` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |
| `train2cobol` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| `cobol2snake` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `cobol2camel` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `iAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` |
| `cobol2pascal` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `cobol2kebab` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `i-am-a--dog-cat-s@c¥s-14-😀-été` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `cobol2train` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `cobol2flat` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |

## Named formatters

| Method | Input | `Str2Name` | `Str2NameUnicode` |
| --- | --- | --- | --- |
| `abbreviation` | `I am a__dog-Cat s@c¥s 14 😀 été` | `Ia` | `Ia` |
| `bool` | `yes` | `Yes` | `Yes` |
| `bool` | `false` | `No` | `No` |
| `constant` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I_AM_A__DOG_CAT_SCS_14__T` | `I_AM_A__DOG_CAT_SCS_14__ETE` |
| `constantRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I_AM_A__DOG_CAT_S@C¥S_14_😀_ÉTÉ` | `I_AM_A__DOG_CAT_S@C¥S_14_😀_ÉTÉ` |
| `cssClass` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i-am-a__dog-cat-scs-14--t` | `i-am-a__dog-cat-scs-14--ete` |
| `cssClassRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I-am-a__dog-Cat-sc¥s-14--été` | `I-am-a__dog-Cat-sc¥s-14--été` |
| `cssId` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i-am-a-dog-cat-scs-14-t` | `i-am-a-dog-cat-scs-14-ete` |
| `cssIdRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i-am-a-dog-cat-scs-14-t` | `i-am-a-dog-cat-scs-14-t` |
| `domain` | `https://www.Été a__b s@c¥s 😀.io/path` | `t-a--b-scs-.io` | `ete-a--b-scs-.io` |
| `filepath` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i_am_a__dog_cat_scs_14__t` | `i_am_a__dog_cat_scs_14__ete` |
| `filepathRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `host` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i-am-a-dog-cat-scs-14-t` | `i-am-a-dog-cat-scs-14-t` |
| `httpHeader` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I-Am-A--Dog-Cat-Scs-14--T` | `I-Am-A--Dog-Cat-Scs-14--Ete` |
| `httpHeaderRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `id` | `I am a__dog-Cat s@c¥s 14 😀 été` | `iamadogcatscs14t` | `iamadogcatscs14ete` |
| `idRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `iamadogcats@c¥s14😀été` | `iamadogcats@c¥s14😀été` |
| `idUpper` | `I am a__dog-Cat s@c¥s 14 😀 été` | `IAMADOGCATSCS14T` | `IAMADOGCATSCS14ETE` |
| `idUpperRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `IAMADOGCATS@C¥S14😀ÉTÉ` | `IAMADOGCATS@C¥S14😀ÉTÉ` |
| `initials` | `I am a__dog-Cat s@c¥s 14 😀 été` | `iaad` | `iaad` |
| `label` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I am a dog Cat s@c¥s 14 😀 été` | `I am a dog Cat s@c¥s 14 😀 été` |
| `machine` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i_am_a__dog_cat_scs_14__t` | `i_am_a__dog_cat_scs_14__ete` |
| `machineRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `phpClass` | `I am a__dog-Cat s@c¥s 14 😀 été` | `IamADogCatScs14T` | `IamADogCatScs14Ete` |
| `phpClassRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `phpFunction` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i_am_a__dog_cat_scs_14__t` | `i_am_a__dog_cat_scs_14__ete` |
| `phpFunctionRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `phpMethod` | `I am a__dog-Cat s@c¥s 14 😀 été` | `iAmADogCatScs14T` | `iAmADogCatScs14Ete` |
| `phpMethodRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `iAmADogCatS@c¥s14😀Été` | `iAmADogCatS@c¥s14😀Été` |
| `phpNamespace` | `I am a__dog-Cat s@c¥s 14 😀 été` | `IAmADogCatScs14T` | `IAmADogCatScs14Ete` |
| `phpNamespaceRaw` | `I am a__dog-Cat s@c¥s 14 😀 été` | `IAmADogCatS@c¥s14😀Été` | `IAmADogCatS@c¥s14😀Été` |
| `phpPackage` | `I am a__dog/Cat s@c¥s 14 😀 été` | `i-am-a__dog/cat-scs-14-t` | `i-am-a__dog/cat-scs-14-t` |
| `phpPackageName` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i-am-a__dog-cat-scs-14-t` | `i-am-a__dog-cat-scs-14-t` |
| `phpPackageNamespace` | `I am a__dog-Cat s@c¥s 14 😀 été` | `i-am-a__dog-cat-scs-14-t` | `i-am-a__dog-cat-scs-14-t` |
| `sentence` | `I am a__dog-Cat s@c¥s 14 😀 été` | `I am a dog-cat s@c¥s 14 😀 été` | `I am a dog-cat s@c¥s 14 😀 été` |

## Contribute

[`CONTRIBUTING.md`](CONTRIBUTING.md) lists the commands that install the dependencies and run the linters, tests and benchmarks. [`RELEASING.md`](RELEASING.md) lists the steps to release a version.

## Security

Every `Str2Name` method transforms the values passed to it and returns the result. The class reads no files, environment variables or network and runs no code from its input.

The generic formatters, the converters, `sentence`, `label`, `abbreviation` and most `*Raw` methods keep unicode, emoji and special characters from the input, and `bool` returns the strings passed to it. The other named formatters return only ASCII, but their output can still start with `-`. `domain`, `phpPackage`, `phpPackageNamespace` and `phpPackageName` keep `.` and can return a dot segment such as `..`, so validate their output before you build a file path from it. Escape every result for its destination, such as HTML, SQL or a shell command, as you would any untrusted string.

To report a vulnerability or verify a release, follow [`SECURITY.md`](SECURITY.md).

---
_This repository was created using the [Scaffold](https://getscaffold.dev/) project template_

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

### `lower`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i am a__dog-cat s@c¥s 14 😀 été` |
| `Str2NameUnicode` | `i am a__dog-cat s@c¥s 14 😀 été` |

### `upper`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I AM A__DOG-CAT S@C¥S 14 😀 ÉTÉ` |
| `Str2NameUnicode` | `I AM A__DOG-CAT S@C¥S 14 😀 ÉTÉ` |

### `snake`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `Str2NameUnicode` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |

### `camel`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `iAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `iAmADogCatS@c¥s14😀Été` |

### `pascal`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `kebab`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `Str2NameUnicode` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |

### `train`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `Str2NameUnicode` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |

### `flat`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

### `cobol`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| `Str2NameUnicode` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |

## Converters between generic formats

### `snake2camel`

| Input | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| --- | --- |
| `Str2Name` | `iAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `iAmADogCatS@c¥s14😀Été` |

### `snake2pascal`

| Input | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `snake2kebab`

| Input | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| --- | --- |
| `Str2Name` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `Str2NameUnicode` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |

### `snake2train`

| Input | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| --- | --- |
| `Str2Name` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `Str2NameUnicode` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |

### `snake2flat`

| Input | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

### `snake2cobol`

| Input | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| --- | --- |
| `Str2Name` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| `Str2NameUnicode` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |

### `camel2snake`

| Input | `iAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `i_am_a_dog_cat_s@c¥s_14😀_été` |
| `Str2NameUnicode` | `i_am_a_dog_cat_s@c¥s_14😀_été` |

### `camel2pascal`

| Input | `iAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `camel2kebab`

| Input | `iAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `i-am-a-dog-cat-s@c¥s-14😀-été` |
| `Str2NameUnicode` | `i-am-a-dog-cat-s@c¥s-14😀-été` |

### `camel2train`

| Input | `iAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` |
| `Str2NameUnicode` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` |

### `camel2flat`

| Input | `iAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

### `camel2cobol`

| Input | `iAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` |
| `Str2NameUnicode` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` |

### `pascal2snake`

| Input | `IAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `i_am_a_dog_cat_s@c¥s_14😀_été` |
| `Str2NameUnicode` | `i_am_a_dog_cat_s@c¥s_14😀_été` |

### `pascal2camel`

| Input | `IAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `iAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `iAmADogCatS@c¥s14😀Été` |

### `pascal2kebab`

| Input | `IAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `i-am-a-dog-cat-s@c¥s-14😀-été` |
| `Str2NameUnicode` | `i-am-a-dog-cat-s@c¥s-14😀-été` |

### `pascal2train`

| Input | `IAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` |
| `Str2NameUnicode` | `I-Am-A-Dog-Cat-S@c¥s-14😀-Été` |

### `pascal2flat`

| Input | `IAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

### `pascal2cobol`

| Input | `IAmADogCatS@c¥s14😀Été` |
| --- | --- |
| `Str2Name` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` |
| `Str2NameUnicode` | `I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ` |

### `kebab2snake`

| Input | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `Str2NameUnicode` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |

### `kebab2camel`

| Input | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| --- | --- |
| `Str2Name` | `iAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `iAmADogCatS@c¥s14😀Été` |

### `kebab2pascal`

| Input | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `kebab2train`

| Input | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| --- | --- |
| `Str2Name` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `Str2NameUnicode` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |

### `kebab2flat`

| Input | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

### `kebab2cobol`

| Input | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| --- | --- |
| `Str2Name` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| `Str2NameUnicode` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |

### `train2snake`

| Input | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `Str2NameUnicode` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |

### `train2camel`

| Input | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| --- | --- |
| `Str2Name` | `iAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `iAmADogCatS@c¥s14😀Été` |

### `train2pascal`

| Input | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `train2kebab`

| Input | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| --- | --- |
| `Str2Name` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `Str2NameUnicode` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |

### `train2flat`

| Input | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

### `train2cobol`

| Input | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| --- | --- |
| `Str2Name` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| `Str2NameUnicode` | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |

### `cobol2snake`

| Input | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `Str2NameUnicode` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |

### `cobol2camel`

| Input | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| --- | --- |
| `Str2Name` | `iAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `iAmADogCatS@c¥s14😀Été` |

### `cobol2pascal`

| Input | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `cobol2kebab`

| Input | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| --- | --- |
| `Str2Name` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |
| `Str2NameUnicode` | `i-am-a--dog-cat-s@c¥s-14-😀-été` |

### `cobol2train`

| Input | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| --- | --- |
| `Str2Name` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `Str2NameUnicode` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |

### `cobol2flat`

| Input | `I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

## Named formatters

### `abbreviation`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `Ia` |
| `Str2NameUnicode` | `Ia` |

### `bool`

| Input | `yes` | `false` |
| --- | --- | --- |
| `Str2Name` | `Yes` | `No` |
| `Str2NameUnicode` | `Yes` | `No` |

### `constant`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I_AM_A__DOG_CAT_SCS_14__T` |
| `Str2NameUnicode` | `I_AM_A__DOG_CAT_SCS_14__ETE` |

### `constantRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I_AM_A__DOG_CAT_S@C¥S_14_😀_ÉTÉ` |
| `Str2NameUnicode` | `I_AM_A__DOG_CAT_S@C¥S_14_😀_ÉTÉ` |

### `cssClass`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a__dog-cat-scs-14--t` |
| `Str2NameUnicode` | `i-am-a__dog-cat-scs-14--ete` |

### `cssClassRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I-am-a__dog-Cat-sc¥s-14--été` |
| `Str2NameUnicode` | `I-am-a__dog-Cat-sc¥s-14--été` |

### `cssId`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a-dog-cat-scs-14-t` |
| `Str2NameUnicode` | `i-am-a-dog-cat-scs-14-ete` |

### `cssIdRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a-dog-cat-scs-14-t` |
| `Str2NameUnicode` | `i-am-a-dog-cat-scs-14-t` |

### `domain`

| Input | `https://www.Été a__b s@c¥s 😀.io/path` |
| --- | --- |
| `Str2Name` | `t-a--b-scs-.io` |
| `Str2NameUnicode` | `ete-a--b-scs-.io` |

### `filepath`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_scs_14__t` |
| `Str2NameUnicode` | `i_am_a__dog_cat_scs_14__ete` |

### `filepathRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `Str2NameUnicode` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |

### `host`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a-dog-cat-scs-14-t` |
| `Str2NameUnicode` | `i-am-a-dog-cat-scs-14-t` |

### `httpHeader`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I-Am-A--Dog-Cat-Scs-14--T` |
| `Str2NameUnicode` | `I-Am-A--Dog-Cat-Scs-14--Ete` |

### `httpHeaderRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |
| `Str2NameUnicode` | `I-Am-A--Dog-Cat-S@c¥s-14-😀-Été` |

### `id`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `iamadogcatscs14t` |
| `Str2NameUnicode` | `iamadogcatscs14ete` |

### `idRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `iamadogcats@c¥s14😀été` |
| `Str2NameUnicode` | `iamadogcats@c¥s14😀été` |

### `idUpper`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `IAMADOGCATSCS14T` |
| `Str2NameUnicode` | `IAMADOGCATSCS14ETE` |

### `idUpperRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `IAMADOGCATS@C¥S14😀ÉTÉ` |
| `Str2NameUnicode` | `IAMADOGCATS@C¥S14😀ÉTÉ` |

### `initials`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `iaad` |
| `Str2NameUnicode` | `iaad` |

### `label`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I am a dog Cat s@c¥s 14 😀 été` |
| `Str2NameUnicode` | `I am a dog Cat s@c¥s 14 😀 été` |

### `machine`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_scs_14__t` |
| `Str2NameUnicode` | `i_am_a__dog_cat_scs_14__ete` |

### `machineRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `Str2NameUnicode` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |

### `phpClass`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `IamADogCatScs14T` |
| `Str2NameUnicode` | `IamADogCatScs14Ete` |

### `phpClassRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `phpFunction`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_scs_14__t` |
| `Str2NameUnicode` | `i_am_a__dog_cat_scs_14__ete` |

### `phpFunctionRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |
| `Str2NameUnicode` | `i_am_a__dog_cat_s@c¥s_14_😀_été` |

### `phpMethod`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `iAmADogCatScs14T` |
| `Str2NameUnicode` | `iAmADogCatScs14Ete` |

### `phpMethodRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `iAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `iAmADogCatS@c¥s14😀Été` |

### `phpNamespace`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `IAmADogCatScs14T` |
| `Str2NameUnicode` | `IAmADogCatScs14Ete` |

### `phpNamespaceRaw`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `IAmADogCatS@c¥s14😀Été` |
| `Str2NameUnicode` | `IAmADogCatS@c¥s14😀Été` |

### `phpPackage`

| Input | `I am a__dog/Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a__dog/cat-scs-14-t` |
| `Str2NameUnicode` | `i-am-a__dog/cat-scs-14-t` |

### `phpPackageName`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a__dog-cat-scs-14-t` |
| `Str2NameUnicode` | `i-am-a__dog-cat-scs-14-t` |

### `phpPackageNamespace`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `i-am-a__dog-cat-scs-14-t` |
| `Str2NameUnicode` | `i-am-a__dog-cat-scs-14-t` |

### `sentence`

| Input | `I am a__dog-Cat s@c¥s 14 😀 été` |
| --- | --- |
| `Str2Name` | `I am a dog-cat s@c¥s 14 😀 été` |
| `Str2NameUnicode` | `I am a dog-cat s@c¥s 14 😀 été` |

## Contribute

[`CONTRIBUTING.md`](CONTRIBUTING.md) lists the commands that install the dependencies and run the linters, tests and benchmarks. [`RELEASING.md`](RELEASING.md) lists the steps to release a version.

## Security

Every `Str2Name` method transforms the values passed to it and returns the result. The class reads no files, environment variables or network and runs no code from its input.

The generic formatters, the converters, `sentence`, `label`, `abbreviation` and most `*Raw` methods keep unicode, emoji and special characters from the input, and `bool` returns the strings passed to it. The other named formatters return only ASCII, but their output can still start with `-`. `domain`, `phpPackage`, `phpPackageNamespace` and `phpPackageName` keep `.` and can return a dot segment such as `..`, so validate their output before you build a file path from it. Escape every result for its destination, such as HTML, SQL or a shell command, as you would any untrusted string.

To report a vulnerability or verify a release, follow [`SECURITY.md`](SECURITY.md).

---
_This repository was created using the [Scaffold](https://getscaffold.dev/) project template_

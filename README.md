<p align="center">
  <img width=200px height=200px src="logo.svg" alt="str2name logo">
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
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/AlexSkrypnyk/str2name/badge)](https://scorecard.dev/viewer/?uri=github.com/AlexSkrypnyk/str2name)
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

`str2name` needs PHP 8.3 or later. Install it with Composer:

```bash
composer require alexskrypnyk/str2name
```

To use `Str2Name` without Composer, download `Str2Name.php` from the [releases page](https://github.com/AlexSkrypnyk/str2name/releases). For transliteration, download `Str2NameUnicode.php` instead. Each file works on its own. Check the file before you use it, with the steps for your file:

<details>
<summary>Download and verify <code>Str2Name.php</code></summary>

The steps need `curl`, `gpg`, `gpgv` and [GitHub CLI](https://cli.github.com/) 2.102.0 or later, signed in with `gh auth login` or a `GH_TOKEN`. Run them in an empty directory, and set `VERSION` to the release you want. For 2.0.0 and earlier, write `Str2Name` in place of `str2name` in the checksum filenames and the `--signer-workflow` path.

1. Download the file, the release's checksum file and its signature:

   ```bash
   VERSION=2.1.0
   BASE_URL="https://github.com/AlexSkrypnyk/str2name/releases/download/${VERSION}"
   curl -fsSLO "${BASE_URL}/Str2Name.php"
   curl -fsSLO "${BASE_URL}/str2name-php-${VERSION}.sha256"
   curl -fsSLO "${BASE_URL}/str2name-php-${VERSION}.sha256.asc"
   ```

2. Check that the release key signed the checksum file:

   ```bash
   curl -fsSL https://keys.openpgp.org/vks/v1/by-email/alex%2Bstr2name%40drevops.com | gpg --dearmor > release-key.gpg
   gpgv --keyring ./release-key.gpg "str2name-php-${VERSION}.sha256.asc" "str2name-php-${VERSION}.sha256"
   ```

   Confirm that the output includes `Good signature from "Str2Name releases <alex+str2name@drevops.com>"`.

3. Check the file against the signed checksum:

   ```bash
   sha256sum --check --ignore-missing "str2name-php-${VERSION}.sha256"
   ```

   On macOS, run `shasum -a 256 --check --ignore-missing "str2name-php-${VERSION}.sha256"` instead. Confirm that the output reads `Str2Name.php: OK`.

4. Check that the release workflow built the file from the release's tag:

   ```bash
   gh attestation verify Str2Name.php --repo alexskrypnyk/str2name --signer-workflow AlexSkrypnyk/str2name/.github/workflows/release-php.yml --source-ref "refs/tags/${VERSION}"
   ```

   The command exits with an error when the attestation doesn't match.

</details>

<details>
<summary>Download and verify <code>Str2NameUnicode.php</code></summary>

The steps need `curl`, `gpg`, `gpgv` and [GitHub CLI](https://cli.github.com/) 2.102.0 or later, signed in with `gh auth login` or a `GH_TOKEN`. Run them in an empty directory, and set `VERSION` to the release you want. For 2.0.0 and earlier, write `Str2Name` in place of `str2name` in the checksum filenames and the `--signer-workflow` path.

1. Download the file, the release's checksum file and its signature:

   ```bash
   VERSION=2.1.0
   BASE_URL="https://github.com/AlexSkrypnyk/str2name/releases/download/${VERSION}"
   curl -fsSLO "${BASE_URL}/Str2NameUnicode.php"
   curl -fsSLO "${BASE_URL}/str2name-php-${VERSION}.sha256"
   curl -fsSLO "${BASE_URL}/str2name-php-${VERSION}.sha256.asc"
   ```

2. Check that the release key signed the checksum file:

   ```bash
   curl -fsSL https://keys.openpgp.org/vks/v1/by-email/alex%2Bstr2name%40drevops.com | gpg --dearmor > release-key.gpg
   gpgv --keyring ./release-key.gpg "str2name-php-${VERSION}.sha256.asc" "str2name-php-${VERSION}.sha256"
   ```

   Confirm that the output includes `Good signature from "Str2Name releases <alex+str2name@drevops.com>"`.

3. Check the file against the signed checksum:

   ```bash
   sha256sum --check --ignore-missing "str2name-php-${VERSION}.sha256"
   ```

   On macOS, run `shasum -a 256 --check --ignore-missing "str2name-php-${VERSION}.sha256"` instead. Confirm that the output reads `Str2NameUnicode.php: OK`.

4. Check that the release workflow built the file from the release's tag:

   ```bash
   gh attestation verify Str2NameUnicode.php --repo alexskrypnyk/str2name --signer-workflow AlexSkrypnyk/str2name/.github/workflows/release-php.yml --source-ref "refs/tags/${VERSION}"
   ```

   The command exits with an error when the attestation doesn't match.

</details>

[Verify a PHP release asset](SECURITY.md#verify-a-php-release-asset) explains what each check proves.

Load the file with `require_once`, or register its directory for the namespace in your project's `composer.json`:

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

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i am a__dog-cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i am a__dog-cat s@c¥s 14 😀 été</code></td></tr>
</table>

### `upper`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I AM A__DOG-CAT S@C¥S 14 😀 ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I AM A__DOG-CAT S@C¥S 14 😀 ÉTÉ</code></td></tr>
</table>

### `snake`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
</table>

### `camel`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `pascal`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `kebab`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
</table>

### `train`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
</table>

### `flat`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

### `cobol`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
</table>

## Converters between generic formats

### `snake2camel`

<table>
<tr><td>Input</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `snake2pascal`

<table>
<tr><td>Input</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `snake2kebab`

<table>
<tr><td>Input</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
</table>

### `snake2train`

<table>
<tr><td>Input</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
</table>

### `snake2flat`

<table>
<tr><td>Input</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

### `snake2cobol`

<table>
<tr><td>Input</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
</table>

### `camel2snake`

<table>
<tr><td>Input</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a_dog_cat_s@c¥s_14😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a_dog_cat_s@c¥s_14😀_été</code></td></tr>
</table>

### `camel2pascal`

<table>
<tr><td>Input</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `camel2kebab`

<table>
<tr><td>Input</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a-dog-cat-s@c¥s-14😀-été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a-dog-cat-s@c¥s-14😀-été</code></td></tr>
</table>

### `camel2train`

<table>
<tr><td>Input</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A-Dog-Cat-S@c¥s-14😀-Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A-Dog-Cat-S@c¥s-14😀-Été</code></td></tr>
</table>

### `camel2flat`

<table>
<tr><td>Input</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

### `camel2cobol`

<table>
<tr><td>Input</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ</code></td></tr>
</table>

### `pascal2snake`

<table>
<tr><td>Input</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a_dog_cat_s@c¥s_14😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a_dog_cat_s@c¥s_14😀_été</code></td></tr>
</table>

### `pascal2camel`

<table>
<tr><td>Input</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `pascal2kebab`

<table>
<tr><td>Input</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a-dog-cat-s@c¥s-14😀-été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a-dog-cat-s@c¥s-14😀-été</code></td></tr>
</table>

### `pascal2train`

<table>
<tr><td>Input</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A-Dog-Cat-S@c¥s-14😀-Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A-Dog-Cat-S@c¥s-14😀-Été</code></td></tr>
</table>

### `pascal2flat`

<table>
<tr><td>Input</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

### `pascal2cobol`

<table>
<tr><td>Input</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-AM-A-DOG-CAT-S@C¥S-14😀-ÉTÉ</code></td></tr>
</table>

### `kebab2snake`

<table>
<tr><td>Input</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
</table>

### `kebab2camel`

<table>
<tr><td>Input</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `kebab2pascal`

<table>
<tr><td>Input</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `kebab2train`

<table>
<tr><td>Input</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
</table>

### `kebab2flat`

<table>
<tr><td>Input</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

### `kebab2cobol`

<table>
<tr><td>Input</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
</table>

### `train2snake`

<table>
<tr><td>Input</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
</table>

### `train2camel`

<table>
<tr><td>Input</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `train2pascal`

<table>
<tr><td>Input</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `train2kebab`

<table>
<tr><td>Input</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
</table>

### `train2flat`

<table>
<tr><td>Input</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

### `train2cobol`

<table>
<tr><td>Input</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
</table>

### `cobol2snake`

<table>
<tr><td>Input</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
</table>

### `cobol2camel`

<table>
<tr><td>Input</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `cobol2pascal`

<table>
<tr><td>Input</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `cobol2kebab`

<table>
<tr><td>Input</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a--dog-cat-s@c¥s-14-😀-été</code></td></tr>
</table>

### `cobol2train`

<table>
<tr><td>Input</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
</table>

### `cobol2flat`

<table>
<tr><td>Input</td><td><code>I-AM-A--DOG-CAT-S@C¥S-14-😀-ÉTÉ</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

## Named formatters

### `abbreviation`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>Ia</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>Ia</code></td></tr>
</table>

### `bool`

<table>
<tr><td>Input</td><td><code>yes</code></td><td><code>false</code></td></tr>
<tr><td>Str2Name</td><td><code>Yes</code></td><td><code>No</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>Yes</code></td><td><code>No</code></td></tr>
</table>

### `constant`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I_AM_A__DOG_CAT_SCS_14__T</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I_AM_A__DOG_CAT_SCS_14__ETE</code></td></tr>
</table>

### `constantRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I_AM_A__DOG_CAT_S@C¥S_14_😀_ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I_AM_A__DOG_CAT_S@C¥S_14_😀_ÉTÉ</code></td></tr>
</table>

### `cssClass`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a__dog-cat-scs-14--t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a__dog-cat-scs-14--ete</code></td></tr>
</table>

### `cssClassRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-am-a__dog-Cat-sc¥s-14--été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-am-a__dog-Cat-sc¥s-14--été</code></td></tr>
</table>

### `cssId`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a-dog-cat-scs-14-t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a-dog-cat-scs-14-ete</code></td></tr>
</table>

### `cssIdRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a-dog-cat-scs-14-t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a-dog-cat-scs-14-t</code></td></tr>
</table>

### `domain`

<table>
<tr><td>Input</td><td><code>https://www.Été a__b s@c¥s 😀.io/path</code></td></tr>
<tr><td>Str2Name</td><td><code>t-a--b-scs-.io</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>ete-a--b-scs-.io</code></td></tr>
</table>

### `filepath`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_scs_14__t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_scs_14__ete</code></td></tr>
</table>

### `filepathRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
</table>

### `host`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a-dog-cat-scs-14-t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a-dog-cat-scs-14-t</code></td></tr>
</table>

### `httpHeader`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A--Dog-Cat-Scs-14--T</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A--Dog-Cat-Scs-14--Ete</code></td></tr>
</table>

### `httpHeaderRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I-Am-A--Dog-Cat-S@c¥s-14-😀-Été</code></td></tr>
</table>

### `id`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcatscs14t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcatscs14ete</code></td></tr>
</table>

### `idRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iamadogcats@c¥s14😀été</code></td></tr>
</table>

### `idUpper`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAMADOGCATSCS14T</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAMADOGCATSCS14ETE</code></td></tr>
</table>

### `idUpperRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAMADOGCATS@C¥S14😀ÉTÉ</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAMADOGCATS@C¥S14😀ÉTÉ</code></td></tr>
</table>

### `initials`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>iaad</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iaad</code></td></tr>
</table>

### `label`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I am a dog Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I am a dog Cat s@c¥s 14 😀 été</code></td></tr>
</table>

### `machine`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_scs_14__t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_scs_14__ete</code></td></tr>
</table>

### `machineRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
</table>

### `phpClass`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>IamADogCatScs14T</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IamADogCatScs14Ete</code></td></tr>
</table>

### `phpClassRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `phpFunction`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_scs_14__t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_scs_14__ete</code></td></tr>
</table>

### `phpFunctionRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i_am_a__dog_cat_s@c¥s_14_😀_été</code></td></tr>
</table>

### `phpMethod`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatScs14T</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatScs14Ete</code></td></tr>
</table>

### `phpMethodRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>iAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `phpNamespace`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatScs14T</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatScs14Ete</code></td></tr>
</table>

### `phpNamespaceRaw`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>IAmADogCatS@c¥s14😀Été</code></td></tr>
</table>

### `phpPackage`

<table>
<tr><td>Input</td><td><code>I am a__dog/Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a__dog/cat-scs-14-t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a__dog/cat-scs-14-t</code></td></tr>
</table>

### `phpPackageName`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a__dog-cat-scs-14-t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a__dog-cat-scs-14-t</code></td></tr>
</table>

### `phpPackageNamespace`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>i-am-a__dog-cat-scs-14-t</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>i-am-a__dog-cat-scs-14-t</code></td></tr>
</table>

### `sentence`

<table>
<tr><td>Input</td><td><code>I am a__dog-Cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2Name</td><td><code>I am a dog-cat s@c¥s 14 😀 été</code></td></tr>
<tr><td>Str2NameUnicode</td><td><code>I am a dog-cat s@c¥s 14 😀 été</code></td></tr>
</table>

## Contribute

[`CONTRIBUTING.md`](CONTRIBUTING.md) lists the commands that install the dependencies and run the linters, tests and benchmarks. [`RELEASING.md`](RELEASING.md) lists the steps to release a version.

## Security

Every `Str2Name` method transforms the values passed to it and returns the result. The class reads no files, environment variables or network and runs no code from its input.

The generic formatters, the converters, `sentence`, `label`, `abbreviation` and most `*Raw` methods keep unicode, emoji and special characters from the input, and `bool` returns the strings passed to it. The other named formatters return only ASCII, but their output can still start with `-`. `domain`, `phpPackage`, `phpPackageNamespace` and `phpPackageName` keep `.` and can return a dot segment such as `..`, so validate their output before you build a file path from it. Escape every result for its destination, such as HTML, SQL or a shell command, as you would any untrusted string.

To report a vulnerability or verify a release, follow [`SECURITY.md`](SECURITY.md).

---
_This repository was created using the [Scaffold](https://getscaffold.dev/) project template_

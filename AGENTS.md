# AGENTS.md

This file provides guidance to AI agents when working with code in this repository.

## What this is

A zero-dependency PHP library that converts strings between naming formats (snake, camel, kebab, machine name, CSS class, PHP class, domain and more), shipped as 2 standalone single-file classes with the same public methods: `Str2Name.php` (base) and `Str2NameUnicode.php` (adds transliteration and emoji removal). Requires PHP >= 8.3. Distributed via Composer (`alexskrypnyk/str2name`) or direct download. Everything lives at the repo root - the PSR-4 namespace `AlexSkrypnyk\Str2Name\` maps to `""`, not a `src/` directory.

## Commands

- `composer install` - install dev dependencies. The library commits no `composer.lock`. Needs Composer 2.11 or later, because `config.policy.cooldown` withholds package versions released in the last 3 days.
- `composer test` - run PHPUnit without coverage (fast; use this while iterating).
- `composer test-coverage` - run PHPUnit with coverage (writes `.logs/`; requires the `pcov` or `xdebug` extension).
- `composer test -- --filter CssIdRawTest` - run a single test class (args after `--` pass through to PHPUnit). Also works with a method name or a path: `composer test -- tests/phpunit/Unit/Str2Name/BoolTest.php`.
- `composer lint` - run `phpcs`, then `phpstan`, then `rector --dry-run`. All 3 must pass.
- `composer lint-fix` - auto-fix: runs `rector` then `phpcbf`.
- `composer docs` - regenerate the README method tables from source docblocks (see below).
- `composer docs-lint` - fail if the README is out of date with the docblocks (`php docs.php --fail-on-change`); this is a CI gate.
- `composer benchmark` - run PHPBench once and report the timings.
- `composer benchmark-compare -- --base=<dir> --head=<dir>` - measure 2 checkouts back to back and assert the head against the base (used by CI).
- `composer test-e2e` - run `tests/e2e/no-mbstring.php`, the PHPUnit-free check of the library in whichever `mbstring` mode PHP runs.

CI (`.github/workflows/test-php.yml`) runs `composer lint`, `composer test-coverage`, and `composer docs-lint` across a PHP 8.3 / 8.4 / 8.5 / 8.6 matrix, with both `normal` and `lowest` dependency resolutions. A second job re-runs `tests/e2e/no-mbstring.php` on a PHP build with `mbstring` disabled. Every workflow starts from `permissions: {}` and grants each job only what it needs; give any new job its own `permissions` block. Composer installs in CI run with `--no-scripts`.

`.github/workflows/audit.yml` runs OpenSSF Scorecard, CodeQL and Semgrep (`p/php`); the results appear under **Security > Code scanning**.

## Release a version

`RELEASING.md` describes how to release: the maintainer pushes a bare version tag (`1.2.3` or `1.2.3-rc.1`) on `main` or on a maintenance branch such as `1.x`, and `.github/workflows/release-php.yml` attaches `Str2Name.php` and `Str2NameUnicode.php` with their `.sha256` checksums, GPG signature and `.intoto.jsonl` provenance attestation to the draft release, then publishes it. When asked to release a version, follow it. Update it in the same change as any release workflow.

Every job that publishes a release uses the `release` environment, which only version tags can deploy to and a reviewer must approve. Keep it that way in any new or changed release workflow.

## Architecture

`Str2Name` and `Str2NameUnicode` are classes of `public static` methods. Call them directly: `Str2Name::machine($input)`. The only state is the per-class `replacement()` value (see below). Methods fall into 3 groups (mirrored by the README sections and the `docs.php` grouping logic):

1. **Generic formatters**: `lower`, `upper`, `snake`, `camel`, `pascal`, `kebab`, `train`, `flat`, `cobol`.
2. **Generic converters**: a full `<from>2<to>` matrix (`snake2camel`, `camel2kebab`, `cobol2pascal`, ...). Most are thin wrappers that delegate to a generic formatter, because the formatters are already input-agnostic.
3. **Named formatters**: the text formatters `sentence` and `label`, plus real-world identifiers - `machine`, `constant`, `cssClass`, `cssId`, `phpClass`, `phpMethod`, `phpNamespace`, `phpFunction`, `phpPackage`, `domain`, `httpHeader`, `id`, `idUpper`, `filepath`, `abbreviation`, `bool` and others.

### The `strict` vs `Raw` distinction

Many named formatters come in 2 variants. The plain variant (such as `machine`, `cssClass`, `phpClass`) runs the input through `strict()` first; the `*Raw` variant (such as `machineRaw`, `cssClassRaw`, `phpClassRaw`) skips it, so unicode, emoji and special characters reach the formatter. `cssClassRaw` and `cssIdRaw` still strip the characters their format forbids. `strict()` replaces each run of characters outside `[a-zA-Z0-9_\- ]`; in `Str2NameUnicode` it runs `transliterate()` (accented characters to ASCII via the `MB_MAP` table) first.

### Stripped characters and `replacement()`

Every strip point (`strict()`, `cssClassFilter()`, `cssIdRaw()`, `domain()`, `host()` and `phpPackageSegment()`) goes through the protected `strip()` helper, which replaces each run of matching characters with the value set by `replacement()` (`''`, `-`, `_` or a space; default `''`). A run containing whitespace, `-` or `_` always becomes `-`, so `host()` and `phpPackageSegment()` keep word boundaries. Each call site passes the replacements its output format can contain, and any other value falls back to `-`. The value is a static property per class, so tests that change it must reset it. `emojiRemove()` writes a NUL byte per emoji sequence instead, so `domain()`'s final `strip()` merges it with adjacent stripped characters into 1 replacement. `cssClass()` and `cssId()` filter in 1 pass (through `cssClassFilter()` and `cssIdRaw()`) rather than `strict()` followed by the raw formatter, so a `_` replacement survives.

### 2 hand-maintained classes

`Str2NameUnicode.php` is `Str2Name.php` plus the `MB_MAP` constant, `transliterate()` and `emojiRemove()`; only `strict()`, `domain()`, `cssClass()` and `cssId()` differ in their bodies, each by a `transliterate()` call (and the `emojiRemove()` call in `domain()`). There is no generator and no inheritance by design - apply every other change to both files. The tests are just as separate: `tests/phpunit/Unit/Str2Name/` and `tests/phpunit/Unit/Str2NameUnicode/` are 2 independent suites with the same test files, each asserting its own class's expected output. Never add helpers or parity tests that assert across both classes.

### Internal helper pipeline

Below the public API is a block of `protected static` building blocks that the formatters compose: `mbUcfirst`, `mbLcfirst`, `mbUcwords`, `mbAddSeparatorBeforeUpperCaseChar`, `phpPackageSegment`, `strip` and `strict`, plus `transliterate` (uses the `MB_MAP` const) and `emojiRemove` (a very large generated emoji-matching regex - do not hand-edit it) in `Str2NameUnicode` only. The whole library is deliberately multibyte-safe: use the multibyte-aware helpers (for example `Str2Name::mbStrtolower()`) or `mb_*` functions, never the plain `str*` / `substr` equivalents, when adding or changing code. The `mbstring` extension is optional; the helpers fall back to ASCII behavior when it is absent, and `tests/e2e/no-mbstring.php` guards that path.

### Docblock-driven docs AND tests (most important convention)

Each formatter/converter method carries `@from` / `@to` annotations in its docblock giving an example input and its exact expected output. These annotations are the **single source of truth** consumed by 2 mechanisms:

- `docs.php` reflects over both classes to regenerate the README tables (`composer docs`): 1 table per method, with an input row, 1 output row per class and 1 column per `@from`/`@to` pair. Every method must carry the same `@from` values in both classes, or `docs.php` fails; only the `@to` values differ.
- `CommentsTest` (1 per suite) reflects over them and asserts each method actually produces its documented `@to` output.

Consequence: if you change a method's behavior, you MUST update its `@from`/`@to` docblock and run `composer docs`, or both `CommentsTest` and `composer docs-lint` will fail. A method may carry multiple `@from`/`@to` pairs (such as `bool`); the count of `@from` and `@to` lines must match.

## Test patterns (`tests/phpunit/Unit/Str2Name/` and `tests/phpunit/Unit/Str2NameUnicode/`)

3 distinct styles - pick the one that fits:

- **`CommentsTest`** - the doc-annotation test described above. Covers the documented examples of each method automatically. You rarely edit this; it picks up new methods via reflection.
- **`MethodTestCase` subclasses** - for extensive input/output cases on a single method. Name the class `<Method>Test` (such as `CssIdRawTest` -> `cssIdRaw`); the base maps class name to method name by reflection and runs a `protected static array $cases` of `[input, expected]` pairs against the suite's class. This also works for `protected` helpers (`MbUcfirstTest`, `MbAddSeparatorBeforeUpperCaseCharTest`, ...).
- **Plain `TestCase` subclasses** - for methods with optional arguments or edge cases a single `@from`/`@to` can't express (`AbbreviationTest`, `BoolTest`, `FromListTest`, `ReplacementTest`, `ToListTest`).

PHPUnit is configured with `requireCoverageMetadata="true"`, so every test class needs a coverage attribute or the suite errors: `#[CoversClass(...)]` or `#[CoversMethod(..., '<method>')]` for each class a test of the library exercises.

`tests/phpunit/Functional/` holds tests that drive the repository's own tooling rather than the library, so they carry `#[CoversNothing]` - attributing them to `Str2Name` would credit coverage to code they never execute. They run under the same `composer test` suite.

## Benchmarks (`benchmarks/`)

PHPBench suites cover the generic formatters, the converters, the named formatters, and input scaling. `composer benchmark` runs them once and reports the timings; nothing is stored between runs.

`.github/workflows/benchmark-php.yml` gates them in CI. On a pull request it checks out the base and head revisions into `base/` and `head/`, hands both to `.github/scripts/benchmark-compare.sh`, and fails when a subject gets slower by more than 15%. On a push to `main` the same script measures the merged revision alone and replaces the table on the `Performance benchmarks` issue. Both revisions are measured back to back on 1 runner with 1 toolchain, because the spread between 2 hosts is several times larger than the change most subjects are meant to detect. `tests/phpunit/Functional/BenchmarkComparisonTest.php` drives the script against throwaway checkouts to cover that behavior.

## Coding standards

- `declare(strict_types=1);` is mandatory in every PHP file (enforced by PHPCS `RequireStrictTypes` and Rector).
- PHPCS ruleset (`phpcs.xml`) = Drupal + DrevOps standards. This implies Drupal conventions: 2-space indentation, uppercase `TRUE`/`FALSE`/`NULL`, snake_case local variables, camelCase method names, and full docblocks. Scanned paths: `Str2Name.php`, `Str2NameUnicode.php`, `docs.php`, `tests/phpunit`.
- PHPStan runs at **level 9** (`phpstan.neon`).
- Rector (`rector.php`) enforces PHP 8.3 + dead-code/code-quality/coding-style/type-declaration/naming sets, with a specific skip list - check it before assuming a refactor rule applies.

## Updating from the template

This project was generated from the [Scaffold](https://github.com/AlexSkrypnyk/scaffold) template and can pull the template's latest infrastructure (CI workflows, linting and test configuration) at any time. When you are asked to "update scaffold", fetch the updater skill from the template repository into the local `.claude/skills/` directory, then invoke it:

1. Create the target directory if it does not exist:

   ```bash
   mkdir -p .claude/skills/update-consumer-scaffold
   ```

2. Find the tag of the latest template release:

   ```bash
   gh release view --repo AlexSkrypnyk/scaffold --json tagName --jq .tagName
   ```

3. Download the skill of that release, with `TAG` replaced by the tag from step 2. A published release can't change, so the skill is the one that release shipped:

   ```bash
   curl -fsSL https://raw.githubusercontent.com/AlexSkrypnyk/scaffold/refs/tags/TAG/.scaffold/skills/update-consumer-scaffold/SKILL.md -o .claude/skills/update-consumer-scaffold/SKILL.md
   ```

4. Invoke the `update-consumer-scaffold` skill and follow its steps.

The skill directory is fetched on demand and is git-ignored - it is not committed to the project.

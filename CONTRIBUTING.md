# Contributing

Thanks for considering a contribution to `Str2Name`. It is a small, single-file, zero-dependency PHP library, so the workflow is intentionally lightweight. To release a version, follow [`RELEASING.md`](RELEASING.md).

## Getting started

Requires PHP >= 8.3 and Composer 2.11 or later. The library runs without the `mbstring` extension, but PHPUnit needs it to run the test suite. The project commits no `composer.lock`, so `composer install` resolves the dependencies and skips package versions released in the last 7 days.

```bash
composer install
```

## Development workflow

`Str2Name` and `Str2NameUnicode` are classes of stateless `public static` methods in `Str2Name.php` and `Str2NameUnicode.php`, with the PSR-4 namespace `AlexSkrypnyk\Str2Name\` mapped to the repository root. The only state is the [replacement](README.md#replacement-for-stripped-characters) each class keeps.

Run the checks locally before opening a pull request:

```bash
composer test          # PHPUnit suite (fast, no coverage).
composer test-coverage # Suite with coverage (needs pcov or xdebug).
composer lint          # phpcs, phpstan (level 9), rector --dry-run.
composer lint-fix      # Auto-fix via rector and phpcbf.
```

`composer test-e2e` runs `tests/e2e/no-mbstring.php`, which checks the library without PHPUnit in whichever `mbstring` mode PHP runs. CI also runs it on a PHP build with `mbstring` disabled.

## Documentation is generated from docblocks

Each formatter and converter carries `@from` / `@to` annotations in its docblock, giving an example input and its exact expected output. These annotations are the single source of truth for 2 mechanisms:

- `composer docs` regenerates the method tables in `README.md` from them.
- `tests/phpunit/Unit/CommentsTest.php` asserts each method actually produces its documented `@to` output.

If you change a method's behavior, update its `@from` / `@to` docblock and run `composer docs`. Otherwise `CommentsTest` and the `composer docs-lint` CI gate will fail.

## Keep the 2 classes in step

`Str2NameUnicode.php` is a copy of `Str2Name.php` with 3 additions: the `MB_MAP` table, `transliterate()` and `emojiRemove()`. Only `strict()`, `domain()`, `cssClass()` and `cssId()` call them, and every other method is identical in both files. Make each change in both files.

Tests catch a change made in only 1 file:

- `ParityTest` fails when the 2 classes differ in their public methods, or when they return different output for ASCII input.
- `CommentsTest` checks the `@from` / `@to` examples of both classes.
- Each `MethodTestCase` subclass runs its cases against both classes. When the classes differ for an input, put the expected output of each class in `$overrides`.

## Tests

Add or update tests under `tests/phpunit/Unit/` for any change:

- Extend a `MethodTestCase` subclass named `<Method>Test` for input/output cases on a single method.
- Extend `BothClassesTestCase` for methods with optional arguments or edge cases a single `@from` / `@to` can't express. Its `assertBothClasses()` checks both classes.
- Coverage metadata is required on every test class: `#[CoversClass(...)]` or `#[CoversMethod(...)]` for a test of the library, `#[CoversNothing]` for a test of the repository's own tooling under `tests/phpunit/Functional/`.

The library is deliberately multibyte-safe: use the multibyte-aware helpers (for example `Str2Name::mbStrtolower()`) or `mb_*` functions, never the plain `str*` / `substr` equivalents, when adding or changing code.

## Benchmarking

`composer benchmark` runs PHPBench once and reports the timings. There's no stored baseline, so a comparison measures both revisions on the machine it runs on. The spread between 2 hosts is several times larger than the change most benchmarks are meant to detect.

`composer benchmark-compare` measures 2 checkouts back to back and asserts that no subject in the head one got slower by more than the threshold, which defaults to 15%.

Give the 2 checkouts names of the same length and the same toolchain. A subject that resolves against the working directory costs more for every character of that path. A name 20 characters longer costs about as much as 4 extra directory levels, and the run reports that cost as a difference between the revisions. The script warns when the 2 paths differ in length.

```bash
composer benchmark

mkdir -p .artifacts/bench
git clone -q --no-hardlinks . .artifacts/bench/base
git -C .artifacts/bench/base checkout main
git clone -q --no-hardlinks . .artifacts/bench/head
cp -R vendor .artifacts/bench/base/vendor
cp -R vendor .artifacts/bench/head/vendor
composer benchmark-compare -- --base=.artifacts/bench/base --head=.artifacts/bench/head
```

`composer benchmark` writes `.logs/performance-report.*` as JSON, CSV and HTML. `composer benchmark-compare` prints the aggregate table to the console and writes no files, unless an `--output` is passed through to it after the `--`.

## Pull requests

1. Fork the repository and create a feature branch.
2. Make your change, keeping the diff focused.
3. Run `composer test`, `composer lint` and `composer docs-lint`. Fix every failure.
4. Open a pull request against `main` describing what changed and why. A maintainer merges it after its checks pass: the `Test PHP` and `Benchmark PHP` workflows, the `Security` job of the `Audit` workflow and Codecov.

## Reporting issues

Report bugs and feature requests in the [issue tracker](https://github.com/AlexSkrypnyk/str2name/issues). For security issues, follow [`SECURITY.md`](SECURITY.md) instead of opening a public issue.

## Maintain the project

Only the project's maintainers need the steps in this section.

To pull the latest infrastructure from the Scaffold template, ask Claude Code to "update scaffold". Claude Code follows the instructions in [`AGENTS.md`](AGENTS.md).

To apply the Scaffold repository settings, labels, security settings and rulesets to the GitHub repository, run this command from the project root:

```bash
curl -fsSL https://getscaffold.dev/install.sh | bash -s -- github
```

The command needs [GitHub CLI](https://cli.github.com) and a GitHub token in `SCAFFOLD_GITHUB_TOKEN`. The [GitHub repository setup](https://getscaffold.dev/github) page lists the permissions the token needs. After that, follow [Harden your project](https://getscaffold.dev/harden) for the steps only the owner can take.

# Threat model: str2name
<!-- threat-model-format: 1 -->

## System

`str2name` is a PHP library that converts strings between naming formats. It ships as 2 standalone classes, `Str2Name.php` and `Str2NameUnicode.php`, through Composer and as signed GitHub release assets. An application calls its static methods in its own process, so the library has no service, storage or network access of its own. Everything outside those 2 classes supports development: `docs.php`, `benchmarks/`, `tests/` and `.github/`. GitHub Actions builds and publishes the releases.

## Principals

- P1 Remote party: anyone whose text an application passes to the library. Controls: the string argument of a formatter, including invalid UTF-8 and its length. Trusted for: nothing.
- P2 Application developer: calls the library. Controls: the method, `replacement()`, delimiters, lengths and the `bool` word lists. Trusted for: choosing these values and escaping results for their destination.
- P3 Outside contributor: opens a pull request from a fork. Controls: the pull request's code and metadata. Trusted for: nothing.
- P4 Maintainer: pushes tags, approves the `release` environment and holds the signing key. Trusted for: publishing releases.

## Assets

- A1 Release integrity: a changed asset runs in every application that installs it.
- A2 Signing key and release credentials: whoever holds them can publish assets that pass verification.
- A3 Output guarantees: an application can rely on the character set that the strict formatters document.
- A4 Availability of the calling application (assumed).

## Wanted

- W1 A path that lets P3 run code with write access or secrets, or change a published asset. Where: S2, S3. Why: it reaches A1 and A2 (assumed).
- W2 A strict formatter that returns characters outside its documented set. Where: S1. Why: applications place the result in identifiers (assumed).
- W3 A short input that causes an uncaught error or processing time far out of proportion to its length. Where: S1. Why: P1 controls the input (assumed).
- W4 Verification steps in the documentation that accept an asset the release workflow did not build. Where: S4. Why: users rely on them to detect a changed asset (assumed).

## Not wanted

## Validation

- V1 A library finding names the public method, the input string and the returned value or error.
- V2 A pipeline finding names the event, the principal that triggers it and the step that gains access.
- V3 `composer test` runs the unit tests. `composer test-e2e` checks the behavior for the `mbstring` mode PHP runs in.

## Surfaces

### S1 Formatter methods

- paths: `Str2Name.php`, `Str2NameUnicode.php`
- reached by: P1, P2
- input: the string to convert from P1, and the options from P2
- invariants:
  - I1 `strict()` leaves only ASCII letters, digits, `_`, `-` and the space. Enforced: `Str2Name.php` `strict`, `Str2NameUnicode.php` `strict`.
  - I2 `domain()` returns only lowercase ASCII letters, digits, `-` and `.`. Enforced: `Str2Name.php` `domain`, `Str2NameUnicode.php` `domain`.
  - I3 Delimiters are quoted before they become part of a pattern. Enforced: `Str2Name.php` `abbreviation`, `Str2NameUnicode.php` `abbreviation`.
  - I4 A replacement that the output format can't contain falls back to `-`. Enforced: `Str2Name.php` `strip`, `Str2NameUnicode.php` `strip`.
- sinks: regular expression evaluation; the returned string, which the application places in HTML, SQL, paths or commands

### S2 Release pipeline

- paths: `.github/workflows/release-php.yml`, `.github/workflows/draft-release-notes.yml`
- reached by: P4
- input: the version tag and the commit it points to
- invariants:
  - I5 A release tag is a version and its commit is on the default branch or a maintenance branch. Enforced: `.github/workflows/release-php.yml` `Check release tag`.
  - I6 Only a job in the `release` environment reads the signing key. Enforced: `.github/workflows/release-php.yml` `publish`.
  - I7 The signing key matches the key that keys.openpgp.org has confirmed for the signing address. Enforced: `.github/workflows/release-php.yml` `Sign checksums`.
  - I8 The workflow checks that the tag points to the built commit before it attaches the assets and again before it publishes the release. Enforced: `.github/workflows/release-php.yml` `Attach assets to the release`, `Publish the release`.
- sinks: asset upload, signing, release publication

### S3 Pull request and branch pipelines

- paths: `.github/workflows/test-php.yml`, `.github/workflows/benchmark-php.yml`, `.github/workflows/audit.yml`, `.github/workflows/assign-author.yml`, `.github/scripts/**`, `composer.json`, `renovate.json`
- reached by: P3, P4
- input: pull request code and metadata, and dependency updates
- invariants:
  - I9 Pull request code runs on the `pull_request` event, which gives a fork a read-only token and no secrets. Enforced: `.github/workflows/test-php.yml` `on`, `.github/workflows/benchmark-php.yml` `on`.
  - I10 Each workflow starts with no permissions, and each job lists what it needs. Enforced: `.github/workflows/test-php.yml` `permissions`, `.github/workflows/benchmark-php.yml` `permissions`, `.github/workflows/audit.yml` `permissions`, `.github/workflows/assign-author.yml` `permissions`.
  - I11 The report job writes only to an issue that the repository owner opened. Enforced: `.github/workflows/benchmark-php.yml` `Find performance benchmarks issue`.
- sinks: shell steps, issue and pull request comments

### S4 Release verification instructions

- paths: `README.md`, `SECURITY.md`, `RELEASING.md`
- reached by: P4
- input: the repository name, signing address and filenames that users copy into commands
- invariants:
  - I12 The attestation check names the repository, the release workflow and the tag. Enforced: `SECURITY.md` `Verify a PHP release asset`, `README.md` `Installation`.
  - I13 The signature check trusts only the key fetched for the project's signing address. Enforced: `SECURITY.md` `Verify a PHP release asset`, `README.md` `Installation`.
- sinks: commands that users run

## Global invariants

- G1 The library reads no files, environment variables or network, and runs no code from its input. Enforced: `Str2Name.php` `Str2Name`, `Str2NameUnicode.php` `Str2NameUnicode`.
- G2 Every third-party action in a workflow is pinned to a commit. Enforced: the `uses:` lines in `.github/workflows/*.yml`. Renovate proposes pins through `renovate.json` `pinDigests`, and no check rejects an unpinned action.

# Security policy

This page is for anyone who finds a security issue in this project or wants to check that a release came from it.

## Supported versions

Security fixes go into the latest release only. Before you report an issue, confirm that it affects the latest release or `main`.

## Report a vulnerability

Report a vulnerability privately, so it stays hidden until a fix is out. Use either channel:

- Open a [private security advisory](https://github.com/alexskrypnyk/str2name/security/advisories/new). The same form opens from **Report a vulnerability** on the repository's **Security** tab.
- Email security@drevops.com.

Keep the details out of public issues, pull requests and discussions.

Include the following in your report:

- The affected version, or the commit on `main`
- What an attacker can do with the issue
- The steps to reproduce it, with a proof of concept when you have one
- Any fix or workaround you know of

## What happens after you report

We reply to every report within 14 days. When we confirm the issue, we agree a disclosure date with you and prepare the fix in a private fork.

We disclose the issue in a GitHub security advisory, published with the release that fixes it. The advisory credits you unless you ask to stay anonymous, and it carries a CVE identifier when the issue needs one.

## How releases are signed

Each release asset comes with a `.sha256` file that holds its SHA-256 checksum, and a `.sha256.asc` file that holds a GPG signature of that checksum file. The release workflow signs with the maintainers' key. The public half of that key is on [keys.openpgp.org](https://keys.openpgp.org), under the project's signing address alex+str2name@drevops.com:

```mermaid
sequenceDiagram
    participant M as Maintainers
    participant K as keys.openpgp.org
    participant W as Release workflow
    participant V as You
    M->>K: Upload the public key and confirm alex+str2name@drevops.com
    W->>K: Fetch the key confirmed for alex+str2name@drevops.com
    W->>W: Stop unless it is the signing key
    W->>V: Publish the asset, .sha256 and .sha256.asc
    V->>K: Fetch the key confirmed for alex+str2name@drevops.com
    V->>V: Check the signature, then the checksum
```

keys.openpgp.org publishes an address on a key only after the address owner confirms it from that mailbox. When you fetch the key by the address, you get the key the maintainers confirmed. A signature that checks against that key shows that the maintainers' release workflow signed the checksums, and a matching checksum shows that the asset is the one it signed.

## Verify a PHP release asset

Each release carries a SHA-256 checksum file, its signature and a build provenance attestation for its 2 PHP assets, `Str2Name.php` and `Str2NameUnicode.php`. The attestation shows that this repository's release workflow built the asset. To verify a downloaded asset:

1. From the release page, download the asset and `str2name-php-TAG.sha256`.
2. Check the checksum:

   ```bash
   sha256sum --check --ignore-missing str2name-php-TAG.sha256
   ```

   On macOS, run `shasum -a 256 --check --ignore-missing str2name-php-TAG.sha256` instead.

3. Download `str2name-php-TAG.sha256.asc`. Check the signature against the key that keys.openpgp.org has confirmed for alex+str2name@drevops.com:

   ```bash
   curl -fsSL https://keys.openpgp.org/vks/v1/by-email/alex%2Bstr2name%40drevops.com | gpg --dearmor > release-key.gpg
   gpgv --keyring ./release-key.gpg str2name-php-TAG.sha256.asc str2name-php-TAG.sha256
   ```

   `gpgv` trusts only the key in `release-key.gpg`, so a signature by any other key fails.

4. Check the attestation, which proves the release workflow built the asset from the release's tag. Use [GitHub CLI](https://cli.github.com/) 2.102.0 or later, because earlier versions accept any workflow whose path starts with the `--signer-workflow` value:

   ```bash
   gh attestation verify ASSET --repo alexskrypnyk/str2name --signer-workflow AlexSkrypnyk/str2name/.github/workflows/release-php.yml --source-ref refs/tags/TAG
   ```

Replace `TAG` with the release's tag and `ASSET` with the downloaded filename. For 2.0.0 and earlier, write `Str2Name` in place of `str2name` in the checksum filenames and the `--signer-workflow` path. A release of a private repository carries no attestation, so skip step 4 for it.


<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * Tests the extension-free fallback taken when mbstring is absent.
 *
 * PHPUnit itself requires mbstring, so the fallback branch never runs during a
 * normal CI run. These tests force it by overriding the cached detection flag
 * through reflection, so the library exposes no test-only seam. The genuine
 * no-extension environment is covered separately by tests/e2e/no-mbstring.php.
 */
#[CoversClass(Str2Name::class)]
final class FallbackTest extends TestCase {

  protected const string STANDARD = 'I am a__string-With sp@ce¥s 14 and 😀 unicode élève';

  protected function tearDown(): void {
    $this->forceMbstring(NULL);
    parent::tearDown();
  }

  /**
   * Strict and length-only formatters are identical with or without mbstring.
   */
  #[DataProvider('dataProviderIdenticalUnderFallback')]
  public function testIdenticalUnderFallback(string $method): void {
    $this->forceMbstring(TRUE);
    $with = Str2Name::{$method}(self::STANDARD);

    $this->forceMbstring(FALSE);
    $without = Str2Name::{$method}(self::STANDARD);

    $this->assertSame($with, $without, sprintf('%s() must be identical with and without mbstring', $method));
  }

  public static function dataProviderIdenticalUnderFallback(): array {
    return array_map(static fn(string $method): array => [$method], [
      'machine',
      'constant',
      'phpFunction',
      'phpNamespace',
      'filepath',
      'phpClass',
      'phpMethod',
      'httpHeader',
      'cssClass',
      'cssId',
      'id',
      'idUpper',
      'initials',
      'abbreviation',
    ]);
  }

  /**
   * Generic formatters and *Raw variants degrade to ASCII case folding.
   */
  #[DataProvider('dataProviderDegradesToAsciiUnderFallback')]
  public function testDegradesToAsciiUnderFallback(string $method, string $input, string $expected): void {
    $this->forceMbstring(FALSE);

    $this->assertSame($expected, Str2Name::{$method}($input));
  }

  public static function dataProviderDegradesToAsciiUnderFallback(): \Iterator {
    yield ['lower', 'ÉLÈVE', 'ÉlÈve'];
    yield ['upper', 'élève', 'éLèVE'];
    yield ['snake', 'Élève Café', 'Élève_café'];
    yield ['camel', 'Élève café', 'ÉlèveCafé'];
    yield ['pascal', 'élève café', 'élèveCafé'];
    yield ['kebab', 'Élève Café', 'Élève-café'];
    yield ['train', 'élève café', 'élève-Café'];
    yield ['cobol', 'élève café', 'éLèVE-CAFé'];
    yield ['sentence', 'ÉLÈVE café', 'ÉlÈve café'];
    yield ['constantRaw', 'élève café', 'éLèVE_CAFé'];
    yield ['idUpperRaw', 'élève', 'éLèVE'];
  }

  /**
   * The public proxies take the ASCII branch when mbstring is forced off.
   */
  public function testProxiesUnderFallback(): void {
    $this->forceMbstring(FALSE);

    $this->assertSame('ÉlÈve', Str2Name::mbStrtolower('ÉLÈVE'));
    $this->assertSame('éLèVE', Str2Name::mbStrtoupper('élève'));
    $this->assertSame(5, Str2Name::mbStrlen('élève'));
    $this->assertSame('lè', Str2Name::mbSubstr('élève', 1, 2));
    $this->assertSame(['a', '😀', 'b'], Str2Name::mbStrSplit('a😀b'));
    $this->assertSame([], Str2Name::mbStrSplit(''));
  }

  /**
   * The proxies use the mbstring branch when it is available or forced on.
   */
  public function testProxiesWithMbstring(): void {
    $this->forceMbstring(TRUE);

    $this->assertSame('élève', Str2Name::mbStrtolower('ÉLÈVE'));
    $this->assertSame('ÉLÈVE', Str2Name::mbStrtoupper('élève'));
    $this->assertSame(5, Str2Name::mbStrlen('élève'));
    $this->assertSame('lè', Str2Name::mbSubstr('élève', 1, 2));
    $this->assertSame(['a', '😀', 'b'], Str2Name::mbStrSplit('a😀b'));
  }

  /**
   * Resetting the flag re-detects mbstring from the runtime on the next call.
   */
  public function testDetectionResetsToRuntime(): void {
    $this->forceMbstring(NULL);

    // function_exists('mb_strtolower') is TRUE in the PHPUnit runtime (via the
    // extension or the dev polyfill), so detection picks the mbstring path.
    $this->assertSame('é', Str2Name::mbStrtolower('É'));
  }

  /**
   * The composed helpers take their fallback paths when mbstring is off.
   */
  public function testComposedHelpersUnderFallback(): void {
    $this->forceMbstring(FALSE);

    // Single-word input exercises the mbStrlen()/mbSubstr() fallbacks.
    $this->assertSame('su', Str2Name::abbreviation('supercalifragilistic'));
    // Empty input exercises the empty-string mbStrSplit() fallback.
    $this->assertSame('', Str2Name::camel(''));
    // Fallback of mbAddSeparatorBeforeUpperCaseChar(): the ASCII "A" is
    // separated, but the non-ASCII uppercase is not detected as uppercase.
    $this->assertSame('i_amÉlève', Str2Name::camel2snake('iAmÉlève'));
  }

  /**
   * Invalid UTF-8 splits as the native mb_str_split() splits it, in both modes.
   *
   * The native extension is the reference, because the mbstring polyfill
   * returns FALSE for invalid UTF-8. The expected length is the size of the
   * split, because mb_strlen() counts a truncated sequence differently.
   */
  #[DataProvider('dataProviderInvalidUtf8')]
  #[RequiresPhpExtension('mbstring')]
  public function testInvalidUtf8(bool $mbstring, string $input): void {
    $expected = mb_str_split($input);
    $this->forceMbstring($mbstring);

    $this->assertSame($expected, Str2Name::mbStrSplit($input));

    if (!$mbstring) {
      $this->assertSame(count($expected), Str2Name::mbStrlen($input));
    }
  }

  public static function dataProviderInvalidUtf8(): \Iterator {
    foreach ([TRUE, FALSE] as $mbstring) {
      yield [$mbstring, "abcdef\xff"];
      yield [$mbstring, "\xc3\xa9\xffb"];
      yield [$mbstring, "\xff\xfe"];
      yield [$mbstring, "a\xe3\x81b"];
      yield [$mbstring, "x\xc0\xafy"];
      yield [$mbstring, "a\xe3"];
      yield [$mbstring, "\xf0\x9f\x98"];
    }
  }

  /**
   * Invalid UTF-8 never reaches the mb_str_split() of the mbstring polyfill.
   *
   * The polyfill returns FALSE for invalid UTF-8. Namespaced functions shadow
   * the global ones, so Str2Name sees the polyfill and no extension.
   */
  #[RunInSeparateProcess]
  #[RequiresPhpExtension('mbstring')]
  public function testInvalidUtf8WithPolyfill(): void {
    eval('namespace AlexSkrypnyk\Str2Name; function extension_loaded(string $extension): bool { return $extension !== "mbstring"; } function mb_str_split(string $string): array|false { return \Symfony\Polyfill\Mbstring\Mbstring::mb_str_split($string); }');
    $this->forceMbstring(TRUE);

    $this->assertSame(mb_str_split("abcdef\xff"), Str2Name::mbStrSplit("abcdef\xff"));
    $this->assertSame(['é', 'a'], Str2Name::mbStrSplit('éa'));
  }

  /**
   * The native extension splits by the internal encoding, not only UTF-8.
   */
  #[RequiresPhpExtension('mbstring')]
  public function testNativeSplitFollowsInternalEncoding(): void {
    $this->forceMbstring(TRUE);
    $encoding = mb_internal_encoding();
    mb_internal_encoding('ISO-8859-1');

    try {
      $this->assertSame(["\xe9", 'a', 'b'], Str2Name::mbStrSplit("\xe9ab"));
    }
    finally {
      mb_internal_encoding($encoding);
    }
  }

  /**
   * Invalid UTF-8 input is still capped at the requested length.
   */
  public function testAbbreviationCapsInvalidUtf8UnderFallback(): void {
    $this->forceMbstring(FALSE);

    $this->assertSame('ab', Str2Name::abbreviation("abcdef\xff"));
  }

  protected function forceMbstring(?bool $value): void {
    (new \ReflectionProperty(Str2Name::class, 'mbstring'))->setValue(NULL, $value);
  }

}

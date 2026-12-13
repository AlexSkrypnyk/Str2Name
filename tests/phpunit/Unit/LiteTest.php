<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameLite;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests that the lite build is a behaviour-preserving subset of the library.
 */
#[CoversClass(Str2NameLite::class)]
final class LiteTest extends TestCase {

  protected const array GENERIC_FORMATTERS = ['lower', 'upper', 'snake', 'camel', 'pascal', 'kebab', 'train', 'flat', 'cobol'];

  protected const array CONVERTER_SOURCES = ['snake', 'camel', 'pascal', 'kebab', 'train', 'cobol'];

  protected const array CONVERTER_TARGETS = ['snake', 'camel', 'pascal', 'kebab', 'train', 'flat', 'cobol'];

  protected const array PROXIES = ['mbStrtolower', 'mbStrtoupper', 'mbStrlen', 'mbSubstr', 'mbStrSplit'];

  protected const array INPUTS = [
    '',
    'X',
    'I am a__string-With sp@ce¥s 14 and 😀 unicode élève',
    'ÉLÈVE café',
    'iAmÉlève',
    'HTTPServer2Go',
    'getHTTPResponseCode',
    'snake_case-and kebab Train-Case',
    '  spaced  out  ',
    'a😀b',
    "abcdef\xff",
    "\xc3\xa9\xffb",
  ];

  protected function tearDown(): void {
    $this->forceMbstring(NULL);
    parent::tearDown();
  }

  public function testPublicApi(): void {
    $expected = self::GENERIC_FORMATTERS;

    foreach (self::CONVERTER_SOURCES as $from) {
      foreach (self::CONVERTER_TARGETS as $to) {
        if ($from !== $to) {
          $expected[] = $from . '2' . $to;
        }
      }
    }

    $expected = array_merge($expected, self::PROXIES);

    $this->assertSame($expected, self::publicMethods(), 'The lite build must expose exactly the generic formatters, the converters and the multibyte proxies, in source order.');
    $this->assertCount(50, $expected);
  }

  public function testPublicApiIsSubsetOfLibrary(): void {
    foreach (self::publicMethods() as $method) {
      $lite = new \ReflectionMethod(Str2NameLite::class, $method);
      $full = new \ReflectionMethod(Str2Name::class, $method);

      $this->assertTrue($full->isPublic() && $full->isStatic(), sprintf('%s() must be public and static in Str2Name.', $method));
      $this->assertSame((string) $full->getReturnType(), (string) $lite->getReturnType(), sprintf('%s() must return the same type in both classes.', $method));
      $this->assertSame(self::signature($full), self::signature($lite), sprintf('%s() must take the same parameters in both classes.', $method));
    }
  }

  #[DataProvider('dataProviderExcludesLibraryOnlyMembers')]
  public function testExcludesLibraryOnlyMembers(string $member): void {
    $reflection = new \ReflectionClass(Str2NameLite::class);

    $this->assertFalse($reflection->hasMethod($member) || $reflection->hasConstant($member), sprintf('%s must not be in the lite build.', $member));
  }

  public static function dataProviderExcludesLibraryOnlyMembers(): \Iterator {
    yield ['MB_MAP'];
    yield ['strict'];
    yield ['transliterate'];
    yield ['emojiRemove'];
    yield ['phpPackageSegment'];
    yield ['machine'];
    yield ['machineRaw'];
    yield ['sentence'];
    yield ['label'];
    yield ['domain'];
    yield ['bool'];
    yield ['abbreviation'];
    yield ['fromList'];
    yield ['toList'];
  }

  public function testExcludesUnusedHelpers(): void {
    $reflection = new \ReflectionClass(Str2NameLite::class);
    $helpers = array_map(static fn(\ReflectionMethod $method): string => $method->getName(), $reflection->getMethods(\ReflectionMethod::IS_PROTECTED));

    $this->assertSame(['hasMbstring', 'mbUcfirstChar', 'mbUcfirst', 'mbLcfirst', 'mbUcwords', 'mbAddSeparatorBeforeUpperCaseChar'], $helpers);
    $this->assertSame([], $reflection->getConstants());
    $this->assertSame(['mbstring'], array_map(static fn(\ReflectionProperty $property): string => $property->getName(), $reflection->getProperties()));
  }

  /**
   * Every lite method returns what the library returns, in both mbstring modes.
   */
  #[DataProvider('dataProviderMatchesLibrary')]
  public function testMatchesLibrary(string $method, bool $mbstring): void {
    $this->forceMbstring($mbstring);

    foreach (self::INPUTS as $input) {
      $args = $method === 'mbSubstr' ? [$input, 1, 2] : [$input];

      $this->assertSame(Str2Name::{$method}(...$args), Str2NameLite::{$method}(...$args), sprintf('%s() with mbstring %s: %s', $method, $mbstring ? 'on' : 'off', $input));
    }
  }

  public static function dataProviderMatchesLibrary(): \Iterator {
    foreach (self::publicMethods() as $method) {
      yield $method . ' with mbstring' => [$method, TRUE];
      yield $method . ' without mbstring' => [$method, FALSE];
    }
  }

  /**
   * Detection runs once per class and is independent of the library's cache.
   */
  public function testDetectionIsIndependentOfLibrary(): void {
    (new \ReflectionProperty(Str2Name::class, 'mbstring'))->setValue(NULL, FALSE);
    (new \ReflectionProperty(Str2NameLite::class, 'mbstring'))->setValue(NULL, NULL);

    $this->assertSame('ÉlÈve', Str2Name::lower('ÉLÈVE'));
    $this->assertSame('élève', Str2NameLite::lower('ÉLÈVE'));
  }

  /**
   * List the public methods of the lite class.
   *
   * @return array<int, string>
   *   Method names in source order.
   */
  protected static function publicMethods(): array {
    return array_map(static fn(\ReflectionMethod $method): string => $method->getName(), (new \ReflectionClass(Str2NameLite::class))->getMethods(\ReflectionMethod::IS_PUBLIC));
  }

  /**
   * Describe the parameters of a method.
   *
   * @return array<int, string>
   *   Each parameter as its type, name and default value.
   */
  protected static function signature(\ReflectionMethod $method): array {
    return array_map(static fn(\ReflectionParameter $parameter): string => sprintf('%s $%s = %s', $parameter->getType(), $parameter->getName(), $parameter->isDefaultValueAvailable() ? var_export($parameter->getDefaultValue(), TRUE) : '-'), $method->getParameters());
  }

  /**
   * Set the cached mbstring flag of both classes.
   */
  protected function forceMbstring(?bool $value): void {
    (new \ReflectionProperty(Str2Name::class, 'mbstring'))->setValue(NULL, $value);
    (new \ReflectionProperty(Str2NameLite::class, 'mbstring'))->setValue(NULL, $value);
  }

}

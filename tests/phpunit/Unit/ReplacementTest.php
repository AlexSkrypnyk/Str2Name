<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the replacement for characters a formatter strips.
 */
#[CoversMethod(Str2Name::class, 'replacement')]
#[CoversMethod(Str2NameUnicode::class, 'replacement')]
final class ReplacementTest extends TestCase {

  protected function tearDown(): void {
    $this->resetReplacement();
    parent::tearDown();
  }

  public function testDefault(): void {
    $this->resetReplacement();

    $this->assertSame('', Str2Name::replacement());
    $this->assertSame('', Str2NameUnicode::replacement());
  }

  public function testSetsAcceptedValues(): void {
    foreach ([Str2Name::class, Str2NameUnicode::class] as $class) {
      foreach (['', '_', ' ', '-'] as $value) {
        $this->assertSame($value, $class::replacement($value));
        $this->assertSame($value, $class::replacement());
      }
    }
  }

  /**
   * Assert that an unaccepted value throws and keeps the current one.
   *
   * @param class-string<\AlexSkrypnyk\Str2Name\Str2Name|\AlexSkrypnyk\Str2Name\Str2NameUnicode> $class
   *   The class under test.
   * @param string $value
   *   The rejected value.
   */
  #[DataProvider('dataProviderRejectsInvalid')]
  public function testRejectsInvalid(string $class, string $value): void {
    $class::replacement('_');

    try {
      $class::replacement($value);
      $this->fail(sprintf("'%s' must be rejected.", $value));
    }
    catch (\InvalidArgumentException $exception) {
      $this->assertStringContainsString("got '" . $value . "'", $exception->getMessage());
    }

    $this->assertSame('_', $class::replacement());
  }

  public static function dataProviderRejectsInvalid(): \Iterator {
    foreach ([Str2Name::class, Str2NameUnicode::class] as $class) {
      yield [$class, '@'];
      yield [$class, '--'];
      yield [$class, '.'];
      yield [$class, 'x'];
    }
  }

  public function testClassesAreIndependent(): void {
    Str2Name::replacement('_');

    $this->assertSame('', Str2NameUnicode::replacement());
  }

  /**
   * Assert the output of a formatter for each replacement.
   *
   * @param class-string<\AlexSkrypnyk\Str2Name\Str2Name|\AlexSkrypnyk\Str2Name\Str2NameUnicode> $class
   *   The class under test.
   * @param string $method
   *   The formatter.
   * @param string $input
   *   The input.
   * @param array<string, string> $expected
   *   The expected output keyed by replacement.
   */
  #[DataProvider('dataProviderFormatters')]
  public function testFormatters(string $class, string $method, string $input, array $expected): void {
    foreach ($expected as $replacement => $output) {
      $class::replacement((string) $replacement);

      $this->assertSame($output, $class::{$method}($input), sprintf("%s::%s() with replacement '%s'", $class, $method, $replacement));
    }
  }

  public static function dataProviderFormatters(): \Iterator {
    foreach ([Str2Name::class, Str2NameUnicode::class] as $class) {
      // A run of stripped characters becomes 1 replacement.
      yield [$class, 'machine', 'a@#b', ['-' => 'a_b', '' => 'ab', '_' => 'a_b', ' ' => 'a_b']];
      yield [$class, 'phpClass', 'user@profile', ['-' => 'UserProfile', '' => 'Userprofile', '_' => 'UserProfile', ' ' => 'UserProfile']];
      yield [$class, 'id', 'a@b', ['-' => 'ab', '' => 'ab', '_' => 'ab', ' ' => 'ab']];
      yield [$class, 'cssClassRaw', 'a##b', ['-' => 'a-b', '' => 'ab', '_' => 'a_b', ' ' => 'a-b']];
      yield [$class, 'cssIdRaw', 'a@b', ['-' => 'a-b', '' => 'ab', '_' => 'a_b', ' ' => 'a-b']];
      yield [$class, 'host', 'a@b', ['-' => 'a-b', '' => 'ab', '_' => 'a-b', ' ' => 'a-b']];
      yield [$class, 'domain', 'a@b.com', ['-' => 'a-b.com', '' => 'ab.com', '_' => 'a-b.com', ' ' => 'a-b.com']];
      yield [$class, 'phpPackage', 'my@vendor/my@name', ['-' => 'my-vendor/my-name', '' => 'myvendor/myname', '_' => 'my_vendor/my_name', ' ' => 'my-vendor/my-name']];

      // A stripped run holding a word separator stays a word boundary.
      yield [$class, 'host', 'my site', ['-' => 'my-site', '' => 'my-site', '_' => 'my-site', ' ' => 'my-site']];
      yield [$class, 'host', 'my_web-site', ['-' => 'my-web-site', '' => 'my-web-site']];
      yield [$class, 'host', 'a @ b', ['-' => 'a-b', '' => 'a-b']];
      yield [$class, 'phpPackage', 'my vendor/my name', ['-' => 'my-vendor/my-name', '' => 'my-vendor/my-name', '_' => 'my-vendor/my-name']];

      // The strict CSS formatters keep a configured underscore.
      yield [$class, 'cssClass', 'a@b', ['_' => 'a_b', '-' => 'a-b', '' => 'ab']];
      yield [$class, 'cssId', 'a@b', ['_' => 'a_b', '-' => 'a-b', '' => 'ab']];

      // An emoji next to another stripped character takes 1 replacement.
      yield [$class, 'domain', 'a😀@b.com', ['-' => 'a-b.com', '' => 'ab.com']];
      yield [$class, 'domain', 'a🐻‍❄️b.com', ['-' => 'a-b.com', '' => 'ab.com']];
      yield [$class, 'domain', 'a' . str_repeat('😀', 10000) . 'b.com', ['-' => 'a-b.com', '' => 'ab.com']];
    }

    // Only Str2NameUnicode matches a keycap emoji as 1 sequence.
    yield [Str2Name::class, 'domain', 'a1️⃣b.com', ['-' => 'a1-b.com', '' => 'a1b.com']];
    yield [Str2NameUnicode::class, 'domain', 'a1️⃣b.com', ['-' => 'a-b.com', '' => 'ab.com']];

    // The base class has no emoji table, so emoji reach the final filter.
    yield [Str2Name::class, 'domain', 'a😀👍🏽b.com', ['-' => 'a-b.com', '' => 'ab.com']];
    yield [Str2NameUnicode::class, 'domain', 'a😀👍🏽b.com', ['-' => 'a-b.com', '' => 'ab.com']];

    // Transliteration runs before the strip in Str2NameUnicode only.
    yield [Str2Name::class, 'machine', 'Café menu', ['-' => 'caf__menu', '' => 'caf_menu']];
    yield [Str2NameUnicode::class, 'machine', 'Café menu', ['-' => 'cafe_menu', '' => 'cafe_menu']];
  }

  public function testPhpPackageRejectsEmptySegment(): void {
    foreach ([Str2Name::class, Str2NameUnicode::class] as $class) {
      foreach (['', '-', '_'] as $replacement) {
        $class::replacement($replacement);

        $this->assertSame('', $class::phpPackage('@@/name'), sprintf("%s with replacement '%s'", $class, $replacement));
        $this->assertSame('', $class::phpPackage('vendor/@@'), sprintf("%s with replacement '%s'", $class, $replacement));
      }
    }
  }

  /**
   * Restore the default replacement of both classes.
   */
  protected function resetReplacement(): void {
    Str2Name::replacement('');
    Str2NameUnicode::replacement('');
  }

}

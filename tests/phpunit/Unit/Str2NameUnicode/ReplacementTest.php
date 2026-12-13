<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit\Str2NameUnicode;

use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversMethod(Str2NameUnicode::class, 'replacement')]
final class ReplacementTest extends TestCase {

  protected function tearDown(): void {
    Str2NameUnicode::replacement('');
    parent::tearDown();
  }

  public function testDefault(): void {
    $this->assertSame('', Str2NameUnicode::replacement());
  }

  #[DataProvider('dataProviderSet')]
  public function testSet(string $value): void {
    $this->assertSame($value, Str2NameUnicode::replacement($value));
    $this->assertSame($value, Str2NameUnicode::replacement());
  }

  public static function dataProviderSet(): \Iterator {
    yield [''];
    yield ['-'];
    yield ['_'];
    yield [' '];
  }

  #[DataProvider('dataProviderRejected')]
  public function testRejected(string $value): void {
    Str2NameUnicode::replacement('_');

    $this->expectException(\InvalidArgumentException::class);

    try {
      Str2NameUnicode::replacement($value);
    }
    finally {
      $this->assertSame('_', Str2NameUnicode::replacement());
    }
  }

  public static function dataProviderRejected(): \Iterator {
    yield ['@'];
    yield ['--'];
    yield ['.'];
    yield ['x'];
  }

  #[DataProvider('dataProviderFormatters')]
  public function testFormatters(string $replacement, string $method, string $input, string $expected): void {
    Str2NameUnicode::replacement($replacement);

    $this->assertSame($expected, Str2NameUnicode::{$method}($input));
  }

  public static function dataProviderFormatters(): \Iterator {
    yield ['', 'machine', 'Café menu', 'cafe_menu'];
    yield ['-', 'machine', 'Café menu', 'cafe_menu'];
    yield ['-', 'machine', 'a@#b', 'a_b'];
    yield ['', 'phpClass', 'user@profile', 'Userprofile'];
    yield ['-', 'phpClass', 'user@profile', 'UserProfile'];
    yield ['_', 'cssClass', 'a@b', 'a_b'];
    yield ['_', 'cssClassRaw', 'a##b', 'a_b'];
    yield [' ', 'cssClassRaw', 'a##b', 'a-b'];
    yield ['_', 'cssId', 'a@b', 'a_b'];
    yield ['_', 'cssIdRaw', 'a@b', 'a_b'];
    yield [' ', 'cssIdRaw', 'a@b', 'a-b'];
    yield ['_', 'host', 'a@b', 'a-b'];
    yield ['', 'host', 'my site', 'my-site'];
    yield ['', 'host', 'a @ b', 'a-b'];
    yield ['-', 'domain', 'a😀@b.com', 'a-b.com'];
    yield ['', 'domain', 'a1️⃣b.com', 'ab.com'];
    yield ['_', 'domain', 'a@b.com', 'a-b.com'];
    yield ['_', 'phpPackage', 'my@vendor/my@name', 'my_vendor/my_name'];
    yield ['', 'phpPackage', 'my vendor/my name', 'my-vendor/my-name'];
    yield ['-', 'phpPackage', '@@/name', ''];
    yield ['', 'phpPackage', 'vendor/@@', ''];
  }

}

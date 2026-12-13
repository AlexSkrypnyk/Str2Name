<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversMethod(Str2Name::class, 'fromList')]
#[CoversMethod(Str2NameUnicode::class, 'fromList')]
final class FromListTest extends BothClassesTestCase {

  #[DataProvider('dataProviderFromList')]
  public function testFromList(string $input, array $expected): void {
    $this->assertBothClasses($expected, 'fromList', [$input]);
  }

  public static function dataProviderFromList(): \Iterator {
    yield ['a,b,c', ['a', 'b', 'c']];
    yield ['a, b, c', ['a', 'b', 'c']];
    yield ['a,  b,   c', ['a', 'b', 'c']];
    yield ['a', ['a']];
    yield ['', []];
    yield [',', []];
    yield [', ,', []];
    yield ['a,,b,,,c', ['a', 'b', 'c']];
    yield ['ä,ö,ü', ['ä', 'ö', 'ü']];
    yield ['0,1', ['0', '1']];
    yield ['x, 0, y', ['x', '0', 'y']];
    yield [' 0 ', ['0']];
    yield ['0, ,0', ['0', '0']];
  }

  #[DataProvider('dataProviderFromListCustom')]
  public function testFromListCustom(string $input, string $delimiter, array $expected): void {
    $this->assertBothClasses($expected, 'fromList', [$input, $delimiter]);
  }

  public static function dataProviderFromListCustom(): \Iterator {
    yield ['a;b;c', ';', ['a', 'b', 'c']];
    yield ['a; b; c', ';', ['a', 'b', 'c']];
    yield ['a;b;c', '', ['a;b;c']];
  }

}

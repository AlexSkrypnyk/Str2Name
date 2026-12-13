<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversMethod(Str2Name::class, 'abbreviation')]
#[CoversMethod(Str2NameUnicode::class, 'abbreviation')]
final class AbbreviationTest extends BothClassesTestCase {

  #[DataProvider('dataProviderAbbreviation')]
  public function testAbbreviation(string $input, string $expected): void {
    $this->assertBothClasses($expected, 'abbreviation', [$input]);
  }

  public static function dataProviderAbbreviation(): \Iterator {
    yield ['Test', 'Te'];
    yield ['Two Words', 'TW'];
    yield ['', ''];
    yield ['   ', ''];
    yield ['two Words', 'tW'];
    yield ['Two words', 'Tw'];
    yield ['two words', 'tw'];
    yield ['TWO WORDS', 'TW'];
    yield ['Äpfel Öl', 'ÄÖ'];
    yield ['A B C D E F G H I J K L M N O P Q R S T U V W X Y Z', 'AB'];
    yield ['0', '0'];
    yield ['0 0', '00'];
    yield ['alpha 0 beta', 'a0'];
  }

  #[DataProvider('dataProviderAbbreviationCustom')]
  public function testAbbreviationCustom(string $input, int $length, array $delimiters, string $expected): void {
    $this->assertBothClasses($expected, 'abbreviation', [$input, $length, $delimiters]);
  }

  public static function dataProviderAbbreviationCustom(): \Iterator {
    yield ['two Words Example', 3, [' '], 'tWE'];
    yield ['FOUR WORD EXAMPLE HERE', 4, [' '], 'FWEH'];
    yield ['word-Word', 2, ['-'], 'wW'];
    yield ['word_Word', 2, ['_'], 'wW'];
    yield ['word-Word_proper.Test', 4, ['-', '_', '.'], 'wWpT'];
    yield ['alpha 0 beta', 3, [' '], 'a0b'];
    yield ['a/b c', 2, ['/'], 'ab'];
    yield ['vendor/package name', 3, ['/', ' '], 'vpn'];
    yield ['one]two#three', 3, [']', '#'], 'ott'];
    yield ['one\\two', 2, ['\\'], 'ot'];
  }

  #[DataProvider('dataProviderAbbreviationWithoutDelimiters')]
  public function testAbbreviationWithoutDelimiters(string $input, int $length, array $delimiters, string $expected): void {
    $this->assertBothClasses($expected, 'abbreviation', [$input, $length, $delimiters]);
  }

  public static function dataProviderAbbreviationWithoutDelimiters(): \Iterator {
    // An empty delimiter list, or one that holds only empty strings, leaves the
    // string unsplit, so the whole trimmed value is treated as 1 word.
    yield ['hello', 2, [], 'he'];
    yield ['a b', 2, [], 'a '];
    yield ['one-two-three', 2, [], 'on'];
    yield ['hello world', 3, [''], 'hel'];
    yield ['ab', 2, ['', ''], 'ab'];
  }

}

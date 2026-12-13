<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversMethod;

#[CoversMethod(Str2Name::class, 'cssClassRaw')]
#[CoversMethod(Str2NameUnicode::class, 'cssClassRaw')]
final class CssClassRawTest extends MethodTestCase {

  protected static array $cases = [
    ['abcdefghijklmnopqrstuvwxyz_ABCDEFGHIJKLMNOPQRSTUVWXYZ-0123456789', 'abcdefghijklmnopqrstuvwxyz-ABCDEFGHIJKLMNOPQRSTUVWXYZ-0123456789'],
    ['¡¢£¤¥', '¡¢£¤¥'],
    ['css__identifier__with__double__underscores', 'css__identifier__with__double__underscores'],
    ['invalid!"#$%&\'()*+,./:;<=>?@[\\]^`{|}~ identifier', 'invalid-identifier'],
    ['1css_identifier', '_css-identifier'],
    ['-1css_identifier', '__css-identifier'],
    ['--css_identifier', '__css-identifier'],

    // Literal hashes are not treated as a double-underscore placeholder:
    // a run of '#' becomes the replacement while real '__' pairs are kept.
    ['##', '-'],
    ['a__b##c', 'a__b-c'],
    ['a##__b', 'a-__b'],
    ['keep__these##and__those', 'keep__these-and__those'],
    ['__x##__y__', '__x-__y__'],
  ];

}

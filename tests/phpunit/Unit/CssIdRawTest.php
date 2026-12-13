<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversMethod;

#[CoversMethod(Str2Name::class, 'cssIdRaw')]
#[CoversMethod(Str2NameUnicode::class, 'cssIdRaw')]
final class CssIdRawTest extends MethodTestCase {

  protected static array $cases = [
    ['abcdefghijklmnopqrstuvwxyz-0123456789', 'abcdefghijklmnopqrstuvwxyz-0123456789'],
    ['invalid,./:@\\^`{Üidentifier', 'invalid-identifier'],
    ['ID NAME_[1]', 'id-name-1-'],
    ['test-unique-id', 'test-unique-id'],
  ];

}

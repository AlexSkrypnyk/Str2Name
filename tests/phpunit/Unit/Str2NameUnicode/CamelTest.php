<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit\Str2NameUnicode;

use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversMethod;

#[CoversMethod(Str2NameUnicode::class, 'camel')]
final class CamelTest extends MethodTestCase {

  protected static array $cases = [
    ['', ''],
    ['a', 'a'],
    ['ABC', 'aBC'],
    ['my variable name', 'myVariableName'],
    ['my-variable_name', 'myVariableName'],
    ['MyVariableName', 'myVariableName'],
    ['my  variable', 'myVariable'],
    ['hello_world-foo', 'helloWorldFoo'],
    ['one two three', 'oneTwoThree'],
    ['test123name', 'test123name'],
    ['café élève', 'caféÉlève'],
  ];

}

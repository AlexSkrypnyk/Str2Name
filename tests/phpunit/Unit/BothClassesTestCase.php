<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\TestCase;

/**
 * Base for tests that assert 1 expectation against both classes.
 */
abstract class BothClassesTestCase extends TestCase {

  /**
   * Assert that a method returns the expected value in both classes.
   *
   * @param mixed $expected
   *   The expected return value.
   * @param string $method
   *   The method name.
   * @param array<int, mixed> $args
   *   The arguments.
   */
  protected function assertBothClasses(mixed $expected, string $method, array $args): void {
    foreach ([Str2Name::class, Str2NameUnicode::class] as $class) {
      $this->assertSame($expected, $class::{$method}(...$args), sprintf('%s::%s()', $class, $method));
    }
  }

}

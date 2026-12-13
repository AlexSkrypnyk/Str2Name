<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Per-method base test class.
 *
 * A subclass named <Method>Test provides $cases for the matching method. Each
 * case runs against Str2Name and Str2NameUnicode. $overrides holds the
 * expected output per class where the 2 classes differ, keyed by class and
 * input.
 */
abstract class MethodTestCase extends TestCase {

  protected static array $cases = [];

  protected static array $overrides = [];

  /**
   * Assert the output of the method under test for 1 input.
   *
   * @param class-string $class
   *   The class that declares the method.
   * @param string $input
   *   The input.
   * @param string $expected
   *   The expected output.
   */
  #[DataProvider('dataProviderMethod')]
  public function testMethod(string $class, string $input, string $expected): void {
    $test_class = basename(str_replace('\\', '/', static::class));
    $method_name = lcfirst(str_replace('Test', '', $test_class));

    $reflection = new \ReflectionClass($class);

    if (!$reflection->hasMethod($method_name)) {
      throw new \RuntimeException(sprintf('Method %s does not exist in %s', $method_name, $class));
    }

    $reflection_method = new \ReflectionMethod($class, $method_name);
    if (!$reflection_method->isStatic()) {
      throw new \RuntimeException(sprintf('Method %s is not static in %s', $method_name, $class));
    }

    $result = $reflection_method->invoke(NULL, $input);
    $this->assertSame($expected, $result, sprintf('> %s::%s: %s', $class, $method_name, $input));
  }

  public static function dataProviderMethod(): \Iterator {
    foreach ([Str2Name::class, Str2NameUnicode::class] as $class) {
      foreach (static::$cases as $case) {
        [$input, $expected] = $case;

        yield [$class, $input, static::$overrides[$class][$input] ?? $expected];
      }
    }
  }

}

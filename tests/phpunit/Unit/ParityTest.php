<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests that Str2Name and Str2NameUnicode stay in step.
 *
 * The 2 classes are maintained by hand. They differ only in transliteration
 * and emoji handling, so ASCII input must produce identical output.
 */
#[CoversClass(Str2Name::class)]
#[CoversClass(Str2NameUnicode::class)]
final class ParityTest extends TestCase {

  protected const array INPUTS = [
    '',
    'X',
    'I am a__string-With sp@ce$s 14 and :) ascii text',
    'HTTPServer2Go',
    'getHTTPResponseCode',
    'snake_case-and kebab Train-Case',
    '  spaced  out  ',
    'https://www.Example Site.com/path',
    'my vendor/My Package',
    'yes',
    'a, b,,c',
    'ID NAME_[1]',
    '##weird##',
    "abcdef\xff",
  ];

  protected function tearDown(): void {
    $this->forceMbstring(NULL);
    parent::tearDown();
  }

  public function testSamePublicMethods(): void {
    $this->assertSame(self::publicMethods(Str2Name::class), self::publicMethods(Str2NameUnicode::class));
  }

  /**
   * Assert a method gives the same output in both classes for ASCII input.
   */
  #[DataProvider('dataProviderSameOutputForAscii')]
  public function testSameOutputForAscii(string $method, bool $mbstring): void {
    $this->forceMbstring($mbstring);

    foreach (self::INPUTS as $input) {
      $args = match ($method) {
        'mbSubstr' => [$input, 1, 2],
        'toList' => [[$input, $input]],
        'replacement' => [],
        default => [$input],
      };

      $this->assertSame(Str2Name::{$method}(...$args), Str2NameUnicode::{$method}(...$args), sprintf('%s() with mbstring %s: %s', $method, $mbstring ? 'on' : 'off', $input));
    }
  }

  public static function dataProviderSameOutputForAscii(): \Iterator {
    foreach (array_keys(self::publicMethods(Str2Name::class)) as $method) {
      yield $method . ' with mbstring' => [$method, TRUE];
      yield $method . ' without mbstring' => [$method, FALSE];
    }
  }

  /**
   * List the public methods of a class with their signatures.
   *
   * @param class-string $class
   *   The class.
   *
   * @return array<string, string>
   *   Signatures keyed by method name, in source order.
   */
  protected static function publicMethods(string $class): array {
    $methods = [];

    foreach ((new \ReflectionClass($class))->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
      $parameters = array_map(static fn(\ReflectionParameter $parameter): string => sprintf('%s $%s%s', $parameter->getType(), $parameter->getName(), $parameter->isDefaultValueAvailable() ? ' = ' . var_export($parameter->getDefaultValue(), TRUE) : ''), $method->getParameters());
      $methods[$method->getName()] = sprintf('static %s(%s): %s', $method->getName(), implode(', ', $parameters), $method->getReturnType());
    }

    return $methods;
  }

  /**
   * Set the cached mbstring flag of both classes.
   */
  protected function forceMbstring(?bool $value): void {
    (new \ReflectionProperty(Str2Name::class, 'mbstring'))->setValue(NULL, $value);
    (new \ReflectionProperty(Str2NameUnicode::class, 'mbstring'))->setValue(NULL, $value);
  }

}

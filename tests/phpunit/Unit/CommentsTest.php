<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Unit;

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Str2Name::class)]
#[CoversClass(Str2NameUnicode::class)]
final class CommentsTest extends TestCase {

  /**
   * Assert a documented example of a method.
   *
   * @param class-string $class
   *   The class that declares the method.
   * @param string $method
   *   The method name.
   * @param string $input
   *   The '@from' value.
   * @param string $expected
   *   The '@to' value.
   */
  #[DataProvider('dataProviderMethod')]
  public function testMethod(string $class, string $method, string $input, string $expected): void {
    $this->assertSame($expected, $class::{$method}($input), sprintf('> %s::%s: %s', $class, $method, $input));
  }

  public static function dataProviderMethod(): array {
    $cases = [];

    foreach ([Str2Name::class, Str2NameUnicode::class] as $class) {
      $reflection = new \ReflectionClass($class);
      foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $reflection_method) {
        $method_name = $reflection_method->getName();
        $comment = $reflection_method->getDocComment();
        if ($comment === FALSE) {
          throw new \RuntimeException(sprintf('Method %s::%s does not have a comment', $class, $method_name));
        }

        $tokens = self::extractTokens($comment, $method_name);

        if (empty($tokens)) {
          continue;
        }

        $method_cases = array_map(static fn(array $token): array => [
          $class,
          $method_name,
          $token['from'],
          $token['to'],
        ], $tokens);
        $cases = array_merge($cases, $method_cases);
      }
    }

    return $cases;
  }

  protected static function extractTokens(string $comment, string $method_name): array {
    $result = [];

    $froms = [];
    $tos = [];

    if (preg_match_all('/@from (.*)/', $comment, $from_matches)) {
      $froms = $from_matches[1];
    }

    if (preg_match_all('/@to (.*)/', $comment, $to_matches)) {
      $tos = $to_matches[1];
    }

    $froms = array_values(array_filter(array_map(trim(...), $froms), static fn(string $v): bool => $v !== ''));
    $tos = array_values(array_filter(array_map(trim(...), $tos), static fn(string $v): bool => $v !== ''));

    if (count($froms) !== count($tos)) {
      throw new \RuntimeException(sprintf('The number of @from and @to annotations must be equal for method %s', $method_name));
    }

    foreach ($froms as $i => $from) {
      $result[] = [
        'from' => $from,
        'to' => $tos[$i],
      ];
    }

    return $result;
  }

}

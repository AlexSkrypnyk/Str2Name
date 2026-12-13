<?php

/**
 * @file
 * Lite build generator.
 *
 * Writes Str2NameLite.php from the generic formatter, converter and multibyte
 * proxy sections of Str2Name.php, plus the helpers and properties those
 * methods call.
 */

declare(strict_types=1);

use AlexSkrypnyk\Str2Name\Str2Name;

require_once __DIR__ . '/Str2Name.php';

$sections = [
  'GENERIC FORMATTERS',
  'CONVERTERS BETWEEN GENERIC FORMATS',
  'MULTIBYTE STRING PROXIES',
];

try {
  $lite = build_lite(Str2Name::class, 'Str2NameLite', $sections);
}
catch (\RuntimeException $exception) {
  fwrite(STDERR, $exception->getMessage() . "\n");
  exit(1);
}

$path = __DIR__ . '/Str2NameLite.php';
$current = is_file($path) ? file_get_contents($path) : '';

if ($current === $lite) {
  echo "Str2NameLite.php is up to date. No changes were made.\n";
  exit(0);
}

if (($argv[1] ?? '') === '--fail-on-change') {
  fwrite(STDERR, "Str2NameLite.php is outdated. Run 'composer build-lite' to regenerate it.\n");
  exit(1);
}

file_put_contents($path, $lite);
echo "Str2NameLite.php updated.\n";
exit(0);

/**
 * Build the source of the lite class.
 *
 * @param class-string $class_name
 *   The full class to copy from.
 * @param string $lite_class_name
 *   The short name of the lite class.
 * @param array<int, string> $sections
 *   Names of the source sections whose methods are all kept.
 *
 * @return string
 *   The PHP source of the lite class.
 *
 * @throws \RuntimeException
 *   When the source layout is not recognised, or a kept method references a
 *   constant or a method the full class does not declare.
 */
function build_lite(string $class_name, string $lite_class_name, array $sections): string {
  $reflection = new \ReflectionClass($class_name);
  $lines = file((string) $reflection->getFileName(), FILE_IGNORE_NEW_LINES);

  if ($lines === FALSE) {
    throw new \RuntimeException(sprintf('Failed to read the source of %s.', $class_name));
  }

  $banners = find_banners($lines);

  $methods = [];

  foreach ($reflection->getMethods() as $method) {
    $methods[$method->getName()] = method_range($method, $lines, $banners);
  }

  $queue = array_keys(array_filter($methods, static fn(array $range): bool => in_array($range['section'], $sections, TRUE)));
  $selected = [];
  $properties = [];

  while ($queue !== []) {
    $name = array_shift($queue);

    if (isset($selected[$name])) {
      continue;
    }

    if (!isset($methods[$name])) {
      throw new \RuntimeException(sprintf('Method %s is called by the lite build but %s does not declare it.', $name, $class_name));
    }

    $selected[$name] = $methods[$name];
    $code = implode("\n", array_slice($lines, $methods[$name]['start'], $methods[$name]['end'] - $methods[$name]['start'] + 1));

    if (preg_match('/(?:static|self)::([A-Z][A-Z0-9_]*)\b(?!\()/', $code, $constant) === 1) {
      throw new \RuntimeException(sprintf('Method %s references the constant %s, which the lite build does not carry.', $name, $constant[1]));
    }

    preg_match_all('/(?:static|self)::(\w+)\(/', $code, $calls);
    array_push($queue, ...$calls[1]);

    preg_match_all('/(?:static|self)::\$(\w+)/', $code, $references);

    foreach ($references[1] as $property) {
      $properties[$property] ??= property_range($property, $lines);
    }
  }

  uasort($properties, static fn(array $a, array $b): int => $a['start'] <=> $b['start']);

  $output = [
    '<?php',
    '',
    'declare(strict_types=1);',
    '',
    'namespace ' . $reflection->getNamespaceName() . ';',
    '',
    '/**',
    ' * Convert strings between generic naming formats.',
    ' *',
    ' * Generated from ' . basename((string) $reflection->getFileName()) . ' by build-lite.php. Edit those files, then',
    " * run 'composer build-lite'.",
    ' *',
    ' * phpcs:disable Drupal.Commenting.DocComment.MissingShort',
    ' */',
    'class ' . $lite_class_name . ' {',
    '',
  ];

  foreach ($properties as $range) {
    array_push($output, ...array_slice($lines, $range['start'], $range['end'] - $range['start'] + 1));
    $output[] = '';
  }

  foreach ($banners as $index => $section) {
    $members = array_filter($selected, static fn(array $range): bool => $range['section'] === $section);

    if ($members === []) {
      continue;
    }

    uasort($members, static fn(array $a, array $b): int => $a['start'] <=> $b['start']);

    array_push($output, ...array_slice($lines, $index - 1, 3));
    $output[] = '';

    foreach ($members as $range) {
      array_push($output, ...array_slice($lines, $range['start'], $range['end'] - $range['start'] + 1));
      $output[] = '';
    }
  }

  $output[] = '}';

  return implode("\n", $output) . "\n";
}

/**
 * Find the section banners of a class source.
 *
 * A banner is a section name line between 2 '// ===' rule lines.
 *
 * @param array<int, string> $lines
 *   The source lines.
 *
 * @return array<int, string>
 *   Section names keyed by the index of their name line, in source order.
 */
function find_banners(array $lines): array {
  $banners = [];

  foreach ($lines as $index => $line) {
    if (!isset($lines[$index - 1], $lines[$index + 1])) {
      continue;
    }

    if (!is_banner_rule($lines[$index - 1]) || !is_banner_rule($lines[$index + 1])) {
      continue;
    }

    if (preg_match('/^\s*\/\/ ([A-Z][A-Z ]*)$/', $line, $matches) === 1) {
      $banners[$index] = $matches[1];
    }
  }

  return $banners;
}

/**
 * Check whether a line is a banner rule.
 *
 * @param string $line
 *   The source line.
 *
 * @return bool
 *   TRUE when the line is a '// ===' rule.
 */
function is_banner_rule(string $line): bool {
  return preg_match('/^\s*\/\/ =+$/', $line) === 1;
}

/**
 * Find the lines of a method, from its docblock to its closing brace.
 *
 * @param \ReflectionMethod $method
 *   The method.
 * @param array<int, string> $lines
 *   The source lines.
 * @param array<int, string> $banners
 *   Section names keyed by the index of their name line.
 *
 * @return array{section: string, start: int, end: int}
 *   The section the method sits in and its 0-based first and last line.
 *
 * @throws \RuntimeException
 *   When the method has no docblock or sits outside every section.
 */
function method_range(\ReflectionMethod $method, array $lines, array $banners): array {
  $comment = $method->getDocComment();

  if ($comment === FALSE) {
    throw new \RuntimeException(sprintf('Method %s does not have a docblock.', $method->getName()));
  }

  $declaration = (int) $method->getStartLine() - 1;
  $start = $declaration - substr_count($comment, "\n") - 1;

  if (!str_starts_with(trim($lines[$start] ?? ''), '/**')) {
    throw new \RuntimeException(sprintf('The docblock of method %s does not end on the line before its declaration.', $method->getName()));
  }

  $section = NULL;

  foreach ($banners as $index => $name) {
    if ($index < $start) {
      $section = $name;
    }
  }

  if ($section === NULL) {
    throw new \RuntimeException(sprintf('Method %s is not inside a section.', $method->getName()));
  }

  return ['section' => $section, 'start' => $start, 'end' => (int) $method->getEndLine() - 1];
}

/**
 * Find the lines of a static property, from its docblock to its declaration.
 *
 * @param string $name
 *   The property name.
 * @param array<int, string> $lines
 *   The source lines.
 *
 * @return array{start: int, end: int}
 *   The 0-based first and last line.
 *
 * @throws \RuntimeException
 *   When the property declaration is missing or spans several lines.
 */
function property_range(string $name, array $lines): array {
  $matches = preg_grep('/^\s*(?:public|protected|private) static [^$]*\$' . preg_quote($name, '/') . '\b.*;$/', $lines);

  if ($matches === FALSE || count($matches) !== 1) {
    throw new \RuntimeException(sprintf('Property $%s is not declared on a single line.', $name));
  }

  $end = (int) array_key_first($matches);
  $start = $end;

  if (trim($lines[$end - 1] ?? '') === '*/') {
    while ($start > 0 && !str_starts_with(trim($lines[$start]), '/**')) {
      $start--;
    }
  }

  return ['start' => $start, 'end' => $end];
}

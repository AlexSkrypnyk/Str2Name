<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name\Tests\Functional;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the generator of Str2NameLite.php against throwaway copies.
 */
#[CoversNothing]
final class BuildLiteTest extends TestCase {

  /**
   * Root of the repository.
   */
  protected string $root;

  /**
   * Directory holding the copies built for a single test.
   */
  protected string $workspace;

  #[\Override]
  protected function setUp(): void {
    $this->root = dirname(__DIR__, 3);
    $this->workspace = $this->root . '/.artifacts/tmp/build-lite-' . uniqid();
    $this->assertDirectoryDoesNotExist($this->workspace);
    $this->assertTrue(mkdir($this->workspace, 0777, TRUE));
    $this->assertTrue(copy($this->root . '/Str2Name.php', $this->workspace . '/Str2Name.php'));
    $this->assertTrue(copy($this->root . '/build-lite.php', $this->workspace . '/build-lite.php'));
  }

  #[\Override]
  protected function tearDown(): void {
    exec(sprintf('rm -rf %s', escapeshellarg($this->workspace)));
  }

  public function testGeneratesCommittedFile(): void {
    [$exit_code, $output] = $this->build();

    $this->assertSame(0, $exit_code, $output);
    $this->assertStringContainsString('Str2NameLite.php updated.', $output);
    $this->assertFileEquals($this->root . '/Str2NameLite.php', $this->workspace . '/Str2NameLite.php', "The committed Str2NameLite.php is outdated. Run 'composer build-lite'.");
  }

  public function testFailOnChangePassesWhenUpToDate(): void {
    $this->build();

    [$exit_code, $output] = $this->build(TRUE);

    $this->assertSame(0, $exit_code, $output);
    $this->assertStringContainsString('up to date', $output);
  }

  #[DataProvider('dataProviderFailOnChangeFailsWhenOutdated')]
  public function testFailOnChangeFailsWhenOutdated(?string $current): void {
    if ($current !== NULL) {
      file_put_contents($this->workspace . '/Str2NameLite.php', $current);
    }

    [$exit_code, $output] = $this->build(TRUE);

    $this->assertSame(1, $exit_code, $output);
    $this->assertStringContainsString('outdated', $output);

    if ($current === NULL) {
      $this->assertFileDoesNotExist($this->workspace . '/Str2NameLite.php');
    }
    else {
      $this->assertStringEqualsFile($this->workspace . '/Str2NameLite.php', $current);
    }
  }

  public static function dataProviderFailOnChangeFailsWhenOutdated(): \Iterator {
    yield 'missing' => [NULL];
    yield 'stale' => ["<?php\n"];
  }

  public function testRegeneratesOutdatedFile(): void {
    file_put_contents($this->workspace . '/Str2NameLite.php', "<?php\n");

    [$exit_code, $output] = $this->build();

    $this->assertSame(0, $exit_code, $output);
    $this->assertFileEquals($this->root . '/Str2NameLite.php', $this->workspace . '/Str2NameLite.php');
  }

  public function testFollowsHelperCalls(): void {
    $lite_before = (string) file_get_contents($this->root . '/Str2NameLite.php');
    $this->assertStringNotContainsString('function phpPackageSegment(', $lite_before);

    $this->patchSource('return static::mbStrtolower(str_replace([\' \', \'-\'], \'_\', $string));', 'return static::phpPackageSegment(str_replace([\' \', \'-\'], \'_\', $string));');

    [$exit_code, $output] = $this->build();

    $this->assertSame(0, $exit_code, $output);
    $this->assertStringContainsString('protected static function phpPackageSegment(', (string) file_get_contents($this->workspace . '/Str2NameLite.php'));
  }

  #[DataProvider('dataProviderRejectsUnsupportedReferences')]
  public function testRejectsUnsupportedReferences(string $replacement, string $message): void {
    $this->patchSource('return static::mbStrtolower(str_replace([\' \', \'-\'], \'_\', $string));', $replacement);

    [$exit_code, $output] = $this->build();

    $this->assertSame(1, $exit_code, $output);
    $this->assertStringContainsString($message, $output);
    $this->assertFileDoesNotExist($this->workspace . '/Str2NameLite.php');
  }

  public static function dataProviderRejectsUnsupportedReferences(): \Iterator {
    yield 'constant' => ['return static::mbStrtolower($string) . count(static::MB_MAP);', 'Method snake references the constant MB_MAP'];
    yield 'constant through a helper' => ['return static::strict($string);', 'Method transliterate references the constant MB_MAP'];
    yield 'undeclared method' => ['return static::undeclared($string);', 'Method undeclared is called by the lite build'];
  }

  /**
   * Replace a unique fragment of the copied Str2Name.php.
   */
  protected function patchSource(string $search, string $replace): void {
    $path = $this->workspace . '/Str2Name.php';
    $source = (string) file_get_contents($path);
    $this->assertSame(1, substr_count($source, $search), 'The fragment to patch must appear exactly once.');
    file_put_contents($path, str_replace($search, $replace, $source));
  }

  /**
   * Run the generator in the workspace.
   *
   * @return array{0: int, 1: string}
   *   The exit code and the combined output.
   */
  protected function build(bool $fail_on_change = FALSE): array {
    $command = sprintf('%s %s%s 2>&1', escapeshellarg(PHP_BINARY), escapeshellarg($this->workspace . '/build-lite.php'), $fail_on_change ? ' --fail-on-change' : '');
    exec($command, $output, $exit_code);

    return [$exit_code, implode("\n", $output)];
  }

}

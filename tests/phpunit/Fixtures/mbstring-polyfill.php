<?php

/**
 * @file
 * Shadows mbstring for Str2Name with the polyfill and no native extension.
 *
 * Str2Name calls these functions unqualified, so PHP resolves them in the
 * library namespace before the global one. Require this file only from a test
 * that runs in a separate process.
 */

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name;

use Symfony\Polyfill\Mbstring\Mbstring;

/**
 * Reports the mbstring extension as absent.
 */
function extension_loaded(string $extension): bool {
  return $extension !== 'mbstring';
}

/**
 * Splits a string with the mbstring polyfill.
 *
 * @return array<int, string>|false
 *   The split string, or FALSE for invalid UTF-8.
 */
function mb_str_split(string $string): array|false {
  return Mbstring::mb_str_split($string);
}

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

/**
 * Reports the mbstring extension as absent.
 */
function extension_loaded(string $extension): bool {
  return $extension !== 'mbstring';
}

/**
 * Splits a string as the UTF-8 branch of the polyfill's mb_str_split() does.
 *
 * Reproduced rather than called, because the polyfill gained mb_str_split()
 * after the lowest version that the dependencies allow.
 *
 * @return array<int, string>|false
 *   The split string, or FALSE for invalid UTF-8.
 */
function mb_str_split(string $string): array|false {
  if (strlen($string) <= 1) {
    return $string === '' ? [] : [$string];
  }

  return preg_split('/(.{1})/Aus', $string, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
}

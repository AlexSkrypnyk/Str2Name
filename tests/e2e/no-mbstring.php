<?php

/**
 * @file
 * Standalone extension-less end-to-end check for Str2Name.
 *
 * PHPUnit cannot run without ext-mbstring, because its sebastian/exporter and
 * sebastian/comparator dependencies require it. This dependency-free script
 * verifies the library when the extension is absent.
 *
 * The script requires only Str2Name.php and Str2NameUnicode.php, never the
 * Composer autoloader, so the dev-only mbstring polyfill is never loaded.
 * Without the polyfill and the extension, function_exists('mb_strtolower') is
 * FALSE and MB_CASE_* is undefined.
 */

declare(strict_types=1);

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameUnicode;

require_once __DIR__ . '/../../Str2Name.php';
require_once __DIR__ . '/../../Str2NameUnicode.php';

$mbstring = function_exists('mb_strtolower');
$standard = 'I am a__string-With sp@ce¥s 14 and 😀 unicode élève';

$failures = [];

$check = static function (string $label, string $expected, string $actual) use (&$failures): void {
  if ($actual !== $expected) {
    $failures[] = sprintf("%s\n  expected: %s\n  actual:   %s", $label, $expected, $actual);
  }
};

// Strict and length-only formatters must be identical with or without
// mbstring, because strict() reduces the input to ASCII before any case
// folding.
$check('machine', 'i_am_a__string_with_sp_ce_s_14_and___unicode_eleve', Str2NameUnicode::machine($standard));
$check('constant', 'I_AM_A__STRING_WITH_SP_CE_S_14_AND___UNICODE_ELEVE', Str2NameUnicode::constant($standard));
$check('phpFunction', 'i_am_a__string_with_sp_ce_s_14_and___unicode_eleve', Str2NameUnicode::phpFunction($standard));
$check('phpClass', 'IamAStringWithSpCeS14AndUnicodeEleve', Str2NameUnicode::phpClass($standard));
$check('phpMethod', 'iAmAStringWithSpCeS14AndUnicodeEleve', Str2NameUnicode::phpMethod($standard));
$check('phpNamespace', 'IAmAStringWithSpCeS14AndUnicodeEleve', Str2NameUnicode::phpNamespace($standard));
$check('filepath', 'i_am_a__string_with_sp_ce_s_14_and___unicode_eleve', Str2NameUnicode::filepath($standard));
$check('httpHeader', 'I-Am-A--String-With-Sp-Ce-S-14-And---Unicode-Eleve', Str2NameUnicode::httpHeader($standard));
$check('cssClass', 'i-am-a__string-with-sp-ce-s-14-and---unicode-eleve', Str2NameUnicode::cssClass($standard));
$check('cssId', 'i-am-a-string-with-sp-ce-s-14-and-unicode-eleve', Str2NameUnicode::cssId($standard));
$check('id', 'iamastringwithspces14andunicodeeleve', Str2NameUnicode::id($standard));
$check('idUpper', 'IAMASTRINGWITHSPCES14ANDUNICODEELEVE', Str2NameUnicode::idUpper($standard));
$check('initials', 'iaas', Str2NameUnicode::initials($standard));
$check('Str2Name::machine', 'i_am_a__string_with_sp_ce_s_14_and___unicode__l_ve', Str2Name::machine($standard));
$check('abbreviation', 'Ia', Str2Name::abbreviation($standard));
$check('abbreviation invalid UTF-8', 'ab', Str2Name::abbreviation("abcdef\xff"));
$check('mbStrlen invalid UTF-8', '7', (string) Str2Name::mbStrlen("abcdef\xff"));

// Case folding is full Unicode with mbstring and ASCII without it, by design,
// so the expected output depends on the detected mode.
if ($mbstring) {
  $check('lower', 'élève', Str2Name::lower('ÉLÈVE'));
  $check('upper', 'ÉLÈVE', Str2Name::upper('élève'));
  $check('cobol', 'ÉLÈVE-CAFÉ', Str2Name::cobol('élève café'));
  $check('sentence', 'Élève café', Str2Name::sentence('ÉLÈVE café'));
}
else {
  $check('lower', 'ÉlÈve', Str2Name::lower('ÉLÈVE'));
  $check('upper', 'éLèVE', Str2Name::upper('élève'));
  $check('cobol', 'éLèVE-CAFé', Str2Name::cobol('élève café'));
  $check('sentence', 'ÉlÈve café', Str2Name::sentence('ÉLÈVE café'));
}

// ASCII input must give the same output from both classes in this
// environment.
foreach (get_class_methods(Str2Name::class) as $method) {
  foreach (['I am a__string-With sp@ce$s 14', 'getHTTPResponseCode', 'my vendor/My Package', "abcdef\xff"] as $input) {
    $args = match ($method) {
      'mbSubstr' => [$input, 1, 2],
      'toList' => [[$input]],
      'replacement' => [],
      default => [$input],
    };
    $check('Str2NameUnicode::' . $method . ' ' . $input, var_export(Str2Name::$method(...$args), TRUE), var_export(Str2NameUnicode::$method(...$args), TRUE));
  }
}

fwrite(STDOUT, 'mbstring extension: ' . ($mbstring ? 'present' : 'absent') . "\n");

if ($failures !== []) {
  fwrite(STDERR, "FAIL:\n" . implode("\n", $failures) . "\n");
  exit(1);
}

fwrite(STDOUT, "OK: Str2Name and Str2NameUnicode behave correctly in this environment.\n");
exit(0);

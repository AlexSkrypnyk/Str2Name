<?php

/**
 * @file
 * Standalone extension-less end-to-end check for Str2Name.
 *
 * PHPUnit cannot run without ext-mbstring, because its sebastian/exporter and
 * sebastian/comparator dependencies require it. This dependency-free script
 * verifies the library when the extension is absent.
 *
 * The script requires only Str2Name.php and Str2NameLite.php, never the
 * Composer autoloader, so the dev-only mbstring polyfill is never loaded.
 * Without the polyfill and the extension, function_exists('mb_strtolower') is
 * FALSE and MB_CASE_* is undefined.
 */

declare(strict_types=1);

use AlexSkrypnyk\Str2Name\Str2Name;
use AlexSkrypnyk\Str2Name\Str2NameLite;

require_once __DIR__ . '/../../Str2Name.php';
require_once __DIR__ . '/../../Str2NameLite.php';

$mbstring = function_exists('mb_strtolower');
$standard = 'I am a__string-With sp@ce¥s 14 and 😀 unicode élève';

$failures = [];

$check = static function (string $label, string $expected, string $actual) use (&$failures): void {
  if ($actual !== $expected) {
    $failures[] = sprintf("%s\n  expected: %s\n  actual:   %s", $label, $expected, $actual);
  }
};

// Strict and length-only formatters must be identical with or without
// mbstring, because strict() transliterates to ASCII before any case folding.
$check('machine', 'i_am_a__string_with_spces_14_and__unicode_eleve', Str2Name::machine($standard));
$check('constant', 'I_AM_A__STRING_WITH_SPCES_14_AND__UNICODE_ELEVE', Str2Name::constant($standard));
$check('phpFunction', 'i_am_a__string_with_spces_14_and__unicode_eleve', Str2Name::phpFunction($standard));
$check('phpClass', 'IamAStringWithSpces14AndUnicodeEleve', Str2Name::phpClass($standard));
$check('phpMethod', 'iAmAStringWithSpces14AndUnicodeEleve', Str2Name::phpMethod($standard));
$check('phpNamespace', 'IAmAStringWithSpces14AndUnicodeEleve', Str2Name::phpNamespace($standard));
$check('filepath', 'i_am_a__string_with_spces_14_and__unicode_eleve', Str2Name::filepath($standard));
$check('httpHeader', 'I-Am-A--String-With-Spces-14-And--Unicode-Eleve', Str2Name::httpHeader($standard));
$check('cssClass', 'i-am-a__string-with-spces-14-and--unicode-eleve', Str2Name::cssClass($standard));
$check('cssId', 'i-am-a-string-with-spces-14-and-unicode-eleve', Str2Name::cssId($standard));
$check('id', 'iamastringwithspces14andunicodeeleve', Str2Name::id($standard));
$check('idUpper', 'IAMASTRINGWITHSPCES14ANDUNICODEELEVE', Str2Name::idUpper($standard));
$check('initials', 'iaas', Str2Name::initials($standard));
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

// Every method of the lite build must match the library in this environment.
foreach (get_class_methods(Str2NameLite::class) as $method) {
  foreach ([$standard, 'ÉLÈVE café', 'iAmÉlève', "abcdef\xff"] as $input) {
    $args = $method === 'mbSubstr' ? [$input, 1, 2] : [$input];
    $check('Str2NameLite::' . $method . ' ' . $input, var_export(Str2Name::$method(...$args), TRUE), var_export(Str2NameLite::$method(...$args), TRUE));
  }
}

fwrite(STDOUT, 'mbstring extension: ' . ($mbstring ? 'present' : 'absent') . "\n");

if ($failures !== []) {
  fwrite(STDERR, "FAIL:\n" . implode("\n", $failures) . "\n");
  exit(1);
}

fwrite(STDOUT, "OK: Str2Name and Str2NameLite behave correctly in this environment.\n");
exit(0);

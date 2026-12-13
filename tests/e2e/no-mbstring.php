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
$check('Str2Name::machine', 'i_am_a__string_with_spces_14_and__unicode_lve', Str2Name::machine($standard));
$check('Str2Name::constant', 'I_AM_A__STRING_WITH_SPCES_14_AND__UNICODE_LVE', Str2Name::constant($standard));
$check('Str2Name::phpFunction', 'i_am_a__string_with_spces_14_and__unicode_lve', Str2Name::phpFunction($standard));
$check('Str2Name::phpClass', 'IamAStringWithSpces14AndUnicodeLve', Str2Name::phpClass($standard));
$check('Str2Name::phpMethod', 'iAmAStringWithSpces14AndUnicodeLve', Str2Name::phpMethod($standard));
$check('Str2Name::phpNamespace', 'IAmAStringWithSpces14AndUnicodeLve', Str2Name::phpNamespace($standard));
$check('Str2Name::filepath', 'i_am_a__string_with_spces_14_and__unicode_lve', Str2Name::filepath($standard));
$check('Str2Name::httpHeader', 'I-Am-A--String-With-Spces-14-And--Unicode-Lve', Str2Name::httpHeader($standard));
$check('Str2Name::cssClass', 'i-am-a__string-with-spces-14-and--unicode-lve', Str2Name::cssClass($standard));
$check('Str2Name::cssId', 'i-am-a-string-with-spces-14-and-unicode-lve', Str2Name::cssId($standard));
$check('Str2Name::id', 'iamastringwithspces14andunicodelve', Str2Name::id($standard));
$check('Str2Name::idUpper', 'IAMASTRINGWITHSPCES14ANDUNICODELVE', Str2Name::idUpper($standard));
$check('Str2Name::initials', 'iaas', Str2Name::initials($standard));
$check('Str2Name::abbreviation', 'Ia', Str2Name::abbreviation($standard));
$check('Str2Name::abbreviation invalid UTF-8', 'ab', Str2Name::abbreviation("abcdef\xff"));
$check('Str2Name::mbStrlen invalid UTF-8', '7', (string) Str2Name::mbStrlen("abcdef\xff"));

$check('Str2NameUnicode::machine', 'i_am_a__string_with_spces_14_and__unicode_eleve', Str2NameUnicode::machine($standard));
$check('Str2NameUnicode::constant', 'I_AM_A__STRING_WITH_SPCES_14_AND__UNICODE_ELEVE', Str2NameUnicode::constant($standard));
$check('Str2NameUnicode::phpFunction', 'i_am_a__string_with_spces_14_and__unicode_eleve', Str2NameUnicode::phpFunction($standard));
$check('Str2NameUnicode::phpClass', 'IamAStringWithSpces14AndUnicodeEleve', Str2NameUnicode::phpClass($standard));
$check('Str2NameUnicode::phpMethod', 'iAmAStringWithSpces14AndUnicodeEleve', Str2NameUnicode::phpMethod($standard));
$check('Str2NameUnicode::phpNamespace', 'IAmAStringWithSpces14AndUnicodeEleve', Str2NameUnicode::phpNamespace($standard));
$check('Str2NameUnicode::filepath', 'i_am_a__string_with_spces_14_and__unicode_eleve', Str2NameUnicode::filepath($standard));
$check('Str2NameUnicode::httpHeader', 'I-Am-A--String-With-Spces-14-And--Unicode-Eleve', Str2NameUnicode::httpHeader($standard));
$check('Str2NameUnicode::cssClass', 'i-am-a__string-with-spces-14-and--unicode-eleve', Str2NameUnicode::cssClass($standard));
$check('Str2NameUnicode::cssId', 'i-am-a-string-with-spces-14-and-unicode-eleve', Str2NameUnicode::cssId($standard));
$check('Str2NameUnicode::id', 'iamastringwithspces14andunicodeeleve', Str2NameUnicode::id($standard));
$check('Str2NameUnicode::idUpper', 'IAMASTRINGWITHSPCES14ANDUNICODEELEVE', Str2NameUnicode::idUpper($standard));
$check('Str2NameUnicode::initials', 'iaas', Str2NameUnicode::initials($standard));
$check('Str2NameUnicode::abbreviation', 'Ia', Str2NameUnicode::abbreviation($standard));
$check('Str2NameUnicode::abbreviation invalid UTF-8', 'ab', Str2NameUnicode::abbreviation("abcdef\xff"));
$check('Str2NameUnicode::mbStrlen invalid UTF-8', '7', (string) Str2NameUnicode::mbStrlen("abcdef\xff"));

// Case folding is full Unicode with mbstring and ASCII without it, by design,
// so the expected output depends on the detected mode.
if ($mbstring) {
  $check('Str2Name::lower', 'élève', Str2Name::lower('ÉLÈVE'));
  $check('Str2Name::upper', 'ÉLÈVE', Str2Name::upper('élève'));
  $check('Str2Name::cobol', 'ÉLÈVE-CAFÉ', Str2Name::cobol('élève café'));
  $check('Str2Name::sentence', 'Élève café', Str2Name::sentence('ÉLÈVE café'));
  $check('Str2NameUnicode::lower', 'élève', Str2NameUnicode::lower('ÉLÈVE'));
  $check('Str2NameUnicode::upper', 'ÉLÈVE', Str2NameUnicode::upper('élève'));
  $check('Str2NameUnicode::cobol', 'ÉLÈVE-CAFÉ', Str2NameUnicode::cobol('élève café'));
  $check('Str2NameUnicode::sentence', 'Élève café', Str2NameUnicode::sentence('ÉLÈVE café'));
}
else {
  $check('Str2Name::lower', 'ÉlÈve', Str2Name::lower('ÉLÈVE'));
  $check('Str2Name::upper', 'éLèVE', Str2Name::upper('élève'));
  $check('Str2Name::cobol', 'éLèVE-CAFé', Str2Name::cobol('élève café'));
  $check('Str2Name::sentence', 'ÉlÈve café', Str2Name::sentence('ÉLÈVE café'));
  $check('Str2NameUnicode::lower', 'ÉlÈve', Str2NameUnicode::lower('ÉLÈVE'));
  $check('Str2NameUnicode::upper', 'éLèVE', Str2NameUnicode::upper('élève'));
  $check('Str2NameUnicode::cobol', 'éLèVE-CAFé', Str2NameUnicode::cobol('élève café'));
  $check('Str2NameUnicode::sentence', 'ÉlÈve café', Str2NameUnicode::sentence('ÉLÈVE café'));
}

fwrite(STDOUT, 'mbstring extension: ' . ($mbstring ? 'present' : 'absent') . "\n");

if ($failures !== []) {
  fwrite(STDERR, "FAIL:\n" . implode("\n", $failures) . "\n");
  exit(1);
}

fwrite(STDOUT, "OK: Str2Name and Str2NameUnicode behave correctly in this environment.\n");
exit(0);

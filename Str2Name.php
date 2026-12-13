<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name;

/**
 * Convert strings to named formats.
 *
 * phpcs:disable Drupal.Commenting.DocComment.MissingShort
 */
class Str2Name {

  /**
   * Cached availability of the mbstring functions, or NULL until detected.
   */
  protected static ?bool $mbstring = NULL;

  /**
   * Values accepted by replacement().
   */
  protected const array REPLACEMENTS = ['', '-', '_', ' '];

  /**
   * Replacement for each run of characters a formatter strips.
   */
  protected static string $replacement = '';

  // ===========================================================================
  // CONFIGURATION
  // ===========================================================================

  /**
   * Get or set the replacement for characters a formatter strips.
   *
   * Each run of stripped characters becomes 1 replacement. A formatter whose
   * output format cannot contain the replacement uses '-' instead.
   *
   * @param string|null $replacement
   *   The new replacement: '', '-', '_' or ' '. NULL keeps the current one.
   *
   * @return string
   *   The replacement in effect after the call.
   *
   * @throws \InvalidArgumentException
   *   When the replacement is not an accepted value.
   */
  public static function replacement(?string $replacement = NULL): string {
    if ($replacement === NULL) {
      return static::$replacement;
    }

    if (!in_array($replacement, static::REPLACEMENTS, TRUE)) {
      throw new \InvalidArgumentException(sprintf("The replacement must be one of '', '-', '_' or ' ', got '%s'.", $replacement));
    }

    static::$replacement = $replacement;

    return $replacement;
  }

  // ===========================================================================
  // GENERIC FORMATTERS
  // ===========================================================================

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i am a__string-with sp@ce¥s 14 and 😀 unicode élève
   */
  public static function lower(string $string): string {
    return static::mbStrtolower($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I AM A__STRING-WITH SP@CE¥S 14 AND 😀 UNICODE ÉLÈVE
   */
  public static function upper(string $string): string {
    return static::mbStrtoupper($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   */
  public static function snake(string $string): string {
    return static::mbStrtolower(str_replace([' ', '-'], '_', $string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function camel(string $string): string {
    $string = str_replace(['-', '_'], ' ', $string);
    $string = str_replace(' ', '', static::mbUcwords($string));

    return static::mbLcfirst($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function pascal(string $string): string {
    $string = str_replace(['-', '_'], ' ', $string);

    return str_replace(' ', '', static::mbUcwords($string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   */
  public static function kebab(string $string): string {
    return static::mbStrtolower(str_replace([' ', '_'], '-', $string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   */
  public static function train(string $string): string {
    $string = static::mbStrtolower(str_replace([' ', '_'], '-', $string));

    return static::mbUcwords($string, '-');
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function flat(string $string): string {
    return static::mbStrtolower(str_replace([' ', '-', '_'], '', $string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   */
  public static function cobol(string $string): string {
    return static::mbStrtoupper(str_replace([' ', '_'], '-', $string));
  }

  // ===========================================================================
  // CONVERTERS BETWEEN GENERIC FORMATS
  // ===========================================================================

  /**
   * @from i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   * @to iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function snake2camel(string $string): string {
    return static::camel($string);
  }

  /**
   * @from i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function snake2pascal(string $string): string {
    return static::pascal($string);
  }

  /**
   * @from i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   * @to i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   */
  public static function snake2kebab(string $string): string {
    return static::kebab($string);
  }

  /**
   * @from i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   * @to I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   */
  public static function snake2train(string $string): string {
    return static::train($string);
  }

  /**
   * @from i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function snake2flat(string $string): string {
    return static::flat($string);
  }

  /**
   * @from i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   * @to I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   */
  public static function snake2cobol(string $string): string {
    return static::cobol($string);
  }

  /**
   * @from iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to i_am_a_string_with_sp@ce¥s_14_and😀_unicode_élève
   */
  public static function camel2snake(string $string): string {
    $string = static::mbAddSeparatorBeforeUpperCaseChar($string, '_');

    return static::mbStrtolower($string);
  }

  /**
   * @from iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function camel2pascal(string $string): string {
    return static::mbUcfirst($string);
  }

  /**
   * @from iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to i-am-a-string-with-sp@ce¥s-14-and😀-unicode-élève
   */
  public static function camel2kebab(string $string): string {
    $string = static::mbAddSeparatorBeforeUpperCaseChar($string, '-');

    return static::mbStrtolower($string);
  }

  /**
   * @from iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to I-Am-A-String-With-Sp@ce¥s-14-And😀-Unicode-Élève
   */
  public static function camel2train(string $string): string {
    $string = static::mbAddSeparatorBeforeUpperCaseChar($string, '-');

    return static::mbUcfirst($string);
  }

  /**
   * @from iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function camel2flat(string $string): string {
    return static::flat($string);
  }

  /**
   * @from iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to I-AM-A-STRING-WITH-SP@CE¥S-14-AND😀-UNICODE-ÉLÈVE
   */
  public static function camel2cobol(string $string): string {
    $string = static::mbAddSeparatorBeforeUpperCaseChar($string, '-');

    return static::mbStrtoupper($string);
  }

  /**
   * @from IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to i_am_a_string_with_sp@ce¥s_14_and😀_unicode_élève
   */
  public static function pascal2snake(string $string): string {
    $string = static::mbAddSeparatorBeforeUpperCaseChar($string, '_');

    return static::mbStrtolower($string);
  }

  /**
   * @from IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function pascal2camel(string $string): string {
    return static::mbLcfirst($string);
  }

  /**
   * @from IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to i-am-a-string-with-sp@ce¥s-14-and😀-unicode-élève
   */
  public static function pascal2kebab(string $string): string {
    $string = static::mbAddSeparatorBeforeUpperCaseChar($string, '-');

    return static::mbStrtolower($string);
  }

  /**
   * @from IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to I-Am-A-String-With-Sp@ce¥s-14-And😀-Unicode-Élève
   */
  public static function pascal2train(string $string): string {
    return static::mbAddSeparatorBeforeUpperCaseChar($string, '-');
  }

  /**
   * @from IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function pascal2flat(string $string): string {
    return static::flat($string);
  }

  /**
   * @from IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   * @to I-AM-A-STRING-WITH-SP@CE¥S-14-AND😀-UNICODE-ÉLÈVE
   */
  public static function pascal2cobol(string $string): string {
    $string = static::mbAddSeparatorBeforeUpperCaseChar($string, '-');

    return static::mbStrtoupper($string);
  }

  /**
   * @from i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   * @to i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   */
  public static function kebab2snake(string $string): string {
    return static::snake($string);
  }

  /**
   * @from i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   * @to iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function kebab2camel(string $string): string {
    return static::camel($string);
  }

  /**
   * @from i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function kebab2pascal(string $string): string {
    return static::pascal($string);
  }

  /**
   * @from i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   * @to I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   */
  public static function kebab2train(string $string): string {
    return static::train($string);
  }

  /**
   * @from i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function kebab2flat(string $string): string {
    return static::flat($string);
  }

  /**
   * @from i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   * @to I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   */
  public static function kebab2cobol(string $string): string {
    return static::cobol($string);
  }

  /**
   * @from I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   * @to i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   */
  public static function train2snake(string $string): string {
    return static::snake($string);
  }

  /**
   * @from I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   * @to iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function train2camel(string $string): string {
    return static::camel($string);
  }

  /**
   * @from I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function train2pascal(string $string): string {
    return static::pascal($string);
  }

  /**
   * @from I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   * @to i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   */
  public static function train2kebab(string $string): string {
    return static::kebab($string);
  }

  /**
   * @from I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function train2flat(string $string): string {
    return static::flat($string);
  }

  /**
   * @from I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   * @to I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   */
  public static function train2cobol(string $string): string {
    return static::cobol($string);
  }

  /**
   * @from I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   * @to i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   */
  public static function cobol2snake(string $string): string {
    return static::snake($string);
  }

  /**
   * @from I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   * @to iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function cobol2camel(string $string): string {
    $string = static::kebab($string);

    return static::camel($string);
  }

  /**
   * @from I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function cobol2pascal(string $string): string {
    $string = static::kebab($string);

    return static::pascal($string);
  }

  /**
   * @from I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   * @to i-am-a--string-with-sp@ce¥s-14-and-😀-unicode-élève
   */
  public static function cobol2kebab(string $string): string {
    return static::kebab($string);
  }

  /**
   * @from I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   * @to I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   */
  public static function cobol2train(string $string): string {
    return static::train($string);
  }

  /**
   * @from I-AM-A--STRING-WITH-SP@CE¥S-14-AND-😀-UNICODE-ÉLÈVE
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function cobol2flat(string $string): string {
    return static::flat($string);
  }

  // ===========================================================================
  // NAMED FORMATTERS
  // ===========================================================================

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I am a string-with sp@ce¥s 14 and 😀 unicode élève
   */
  public static function sentence(string $string): string {
    $string = (string) preg_replace('/[\s]{2,}/', ' ', str_replace(['_'], ' ', static::mbStrtolower($string)));

    return static::mbUcfirst($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I am a string With sp@ce¥s 14 and 😀 unicode élève
   */
  public static function label(string $string): string {
    return (string) preg_replace('/[\s]{2,}/', ' ', str_replace(['_', '-'], ' ', $string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i_am_a__string_with_spces_14_and__unicode_lve
   */
  public static function machine(string $string): string {
    $string = static::strict($string);

    return static::snake(str_replace(['-'], ' ', $string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   */
  public static function machineRaw(string $string): string {
    return static::snake(str_replace(['-'], ' ', $string));
  }

  /**
   * @from yes
   * @to Yes
   *
   * @from false
   * @to No
   */
  public static function bool(string|bool|int $value, string $true = 'Yes', string $false = 'No', ?array $trues = NULL): string {
    $trues ??= ['yes', 'true', '1', 1, TRUE, 'on', 'ok', 'y', 'Y'];

    return in_array($value, $trues, TRUE) ? $true : $false;
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to Ia
   *
   * @throws \RuntimeException
   *   When the delimiter pattern fails to split the string.
   */
  public static function abbreviation(string $string, int $length = 2, array $delimiters = [' ']): string {
    $string = trim($string);

    if ($string === '') {
      return '';
    }

    $delimiters = array_filter($delimiters, static fn(string $delim): bool => $delim !== '');

    if ($delimiters === []) {
      $parts = [$string];
    }
    else {
      $parts = preg_split('/[' . implode('', array_map(static fn(string $delim): string => preg_quote($delim, '/'), $delimiters)) . ']/', $string);

      if ($parts === FALSE) {
        // @codeCoverageIgnoreStart
        throw new \RuntimeException('Failed to split string.');
        // @codeCoverageIgnoreEnd
      }
    }

    if (count($parts) === 1) {
      return static::mbStrlen($parts[0]) > $length ? static::mbSubstr($parts[0], 0, $length) : $string;
    }

    $parts = array_filter($parts, static fn(string $part): bool => $part !== '');
    $letters = array_map(static fn(string $word): string => static::mbSubstr($word, 0, 1), $parts);
    $result = implode('', $letters);

    return static::mbSubstr($result, 0, $length);
  }

  /**
   * The result is capped at the first 4 initials.
   *
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to iaas
   */
  public static function initials(string $string): string {
    $result = '';

    foreach (explode('_', static::machine($string)) as $part) {
      if ($part !== '') {
        $result .= static::mbSubstr($part, 0, 1);
      }
    }

    return static::mbSubstr($result, 0, 4);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I_AM_A__STRING_WITH_SPCES_14_AND__UNICODE_LVE
   */
  public static function constant(string $string): string {
    $string = static::strict($string);

    return static::mbStrtoupper(static::snake($string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I_AM_A__STRING_WITH_SP@CE¥S_14_AND_😀_UNICODE_ÉLÈVE
   */
  public static function constantRaw(string $string): string {
    return static::mbStrtoupper(static::snake($string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i_am_a__string_with_spces_14_and__unicode_lve
   */
  public static function phpFunction(string $string): string {
    $string = static::strict($string);

    return static::snake($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   */
  public static function phpFunctionRaw(string $string): string {
    return static::snake($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to IAmAStringWithSpces14AndUnicodeLve
   */
  public static function phpNamespace(string $string): string {
    $string = static::strict($string);

    return static::pascal($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function phpNamespaceRaw(string $string): string {
    return static::pascal($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i_am_a__string_with_spces_14_and__unicode_lve
   */
  public static function filepath(string $string): string {
    return static::machine(trim($string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i_am_a__string_with_sp@ce¥s_14_and_😀_unicode_élève
   */
  public static function filepathRaw(string $string): string {
    return static::machineRaw(trim($string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to IamAStringWithSpces14AndUnicodeLve
   */
  public static function phpClass(string $string): string {
    $string = static::strict($string);
    $string = str_replace(['-', '_'], ' ', $string);

    $result = '';
    $prev = '';

    foreach (explode(' ', $string) as $word) {
      $word = strlen($prev) === 1 && ctype_upper($prev) ? static::mbStrtolower($word) : static::mbUcfirst(static::mbStrtolower($word));
      $result .= $word;
      $prev = $word;
    }

    return $result;
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to IAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function phpClassRaw(string $string): string {
    return static::pascal($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to iAmAStringWithSpces14AndUnicodeLve
   */
  public static function phpMethod(string $string): string {
    $string = static::strict($string);

    return static::camel($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to iAmAStringWithSp@ce¥s14And😀UnicodeÉlève
   */
  public static function phpMethodRaw(string $string): string {
    return static::camel($string);
  }

  /**
   * Format a 'vendor/name' Composer package identifier.
   *
   * Returns an empty string when the input does not split into exactly 2
   * parts or when either part sanitises to only '-' and '_'.
   *
   * @from I am a__string-W/ith sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a__string-w/ith-spces-14-and-unicode-lve
   */
  public static function phpPackage(string $string): string {
    $parts = explode('/', $string);

    if (count($parts) !== 2) {
      return '';
    }

    $namespace = static::phpPackageNamespace($parts[0]);
    $name = static::phpPackageName($parts[1]);

    if (trim($namespace, '-_') === '' || trim($name, '-_') === '') {
      return '';
    }

    return $namespace . '/' . $name;
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a__string-with-spces-14-and-unicode-lve
   */
  public static function phpPackageNamespace(string $string): string {
    return static::phpPackageSegment($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a__string-with-spces-14-and-unicode-lve
   */
  public static function phpPackageName(string $string): string {
    return static::phpPackageSegment($string);
  }

  /**
   * @from https://www.I am a__string-With sp@ce¥s 14.and 😀 un/icode élève
   * @to i-am-a--string-with-spces-14.and--un
   */
  public static function domain(string $string): string {
    $string = trim($string);
    $string = rtrim($string, '/');
    $string = str_replace([' ', '_'], '-', $string);
    $string = (string) preg_replace('/^https?:\/\//', '', $string);

    $string = (string) preg_replace('/^www\./', '', $string);

    if (str_contains($string, '/')) {
      $string = explode('/', $string)[0];
    }

    $string = static::mbStrtolower($string);

    return static::strip($string, '[^a-z\-.0-9]', '-');
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a-string-with-spces-14-and-unicode-lve
   */
  public static function host(string $string): string {
    $string = static::strip(static::mbStrtolower($string), '[^a-z0-9.]', '-');

    return trim($string, '-.');
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I-Am-A--String-With-Spces-14-And--Unicode-Lve
   */
  public static function httpHeader(string $string): string {
    $string = static::strict($string);

    return static::train($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I-Am-A--String-With-Sp@ce¥s-14-And-😀-Unicode-Élève
   */
  public static function httpHeaderRaw(string $string): string {
    return static::train($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a__string-with-spces-14-and--unicode-lve
   */
  public static function cssClass(string $string): string {
    return static::mbStrtolower(static::cssClassFilter($string, '[^\-0-9A-Z_a-z]'));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to I-am-a__string-With-spce¥s-14-and--unicode-élève
   *
   * @see http://www.w3.org/TR/CSS21/syndata.html#characters
   * @see https://api.drupal.org/api/drupal/core%21lib%21Drupal%21Component%21Utility%21Html.php/function/Html%3A%3AcleanCssIdentifier/10
   */
  public static function cssClassRaw(string $string): string {
    return static::cssClassFilter($string, '[^\x{002D}\x{0030}-\x{0039}\x{0041}-\x{005A}\x{005F}\x{0061}-\x{007A}\x{00A1}-\x{FFFF}]', 'u');
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a-string-with-spces-14-and-unicode-lve
   *
   * @see http://www.w3.org/TR/html4/types.html#type-name
   * @see https://api.drupal.org/api/drupal/core%21lib%21Drupal%21Component%21Utility%21Html.php/function/Html%3A%3AgetId/10
   */
  public static function cssId(string $string): string {
    return static::cssIdRaw($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to i-am-a-string-with-spces-14-and-unicode-lve
   *
   * @see http://www.w3.org/TR/html4/types.html#type-name
   * @see https://api.drupal.org/api/drupal/core%21lib%21Drupal%21Component%21Utility%21Html.php/function/Html%3A%3AgetId/10
   */
  public static function cssIdRaw(string $string): string {
    $string = str_replace([' ', '_', '['], '-', static::mbStrtolower($string));
    $string = static::strip($string, '[^A-Za-z0-9\-_]', '-_');

    return (string) preg_replace('/-+/', '-', $string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to iamastringwithspces14andunicodelve
   */
  public static function id(string $string): string {
    $string = static::strict($string);

    return static::flat($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to iamastringwithsp@ce¥s14and😀unicodeélève
   */
  public static function idRaw(string $string): string {
    return static::flat($string);
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to IAMASTRINGWITHSPCES14ANDUNICODELVE
   */
  public static function idUpper(string $string): string {
    $string = static::strict($string);

    return static::mbStrtoupper(static::flat($string));
  }

  /**
   * @from I am a__string-With sp@ce¥s 14 and 😀 unicode élève
   * @to IAMASTRINGWITHSP@CE¥S14AND😀UNICODEÉLÈVE
   */
  public static function idUpperRaw(string $string): string {
    return static::mbStrtoupper(static::flat($string));
  }

  // ===========================================================================
  // LIST CONVERTERS
  // ===========================================================================

  /**
   * Convert a string to an array using a delimiter.
   *
   * Each item is trimmed, and empty items are dropped.
   *
   * @param string $string
   *   The string to convert to an array.
   * @param string $delimiter
   *   The delimiter to use for splitting. Defaults to comma; an empty string
   *   also splits on comma.
   *
   * @return array
   *   The array of values.
   */
  public static function fromList(string $string, string $delimiter = ','): array {
    // explode() rejects an empty delimiter, so an empty string means comma.
    return array_values(array_filter(array_map(trim(...), explode($delimiter !== '' ? $delimiter : ',', $string)), static fn(string $item): bool => $item !== ''));
  }

  /**
   * Convert an array to a delimited string.
   *
   * @param array $value
   *   The array to convert to a string.
   * @param string $delimiter
   *   The delimiter to use for joining. Defaults to comma.
   * @param bool $append_end
   *   Whether to append the delimiter at the end. Defaults to FALSE.
   *
   * @return string
   *   The delimited string.
   */
  public static function toList(array $value, string $delimiter = ',', bool $append_end = FALSE): string {
    return implode($delimiter, $value) . ($append_end ? $delimiter : '');
  }

  // ===========================================================================
  // MULTIBYTE STRING PROXIES
  // ===========================================================================

  /**
   * Multibyte-aware strtolower with an extension-free fallback.
   */
  public static function mbStrtolower(string $string): string {
    return static::hasMbstring() ? mb_strtolower($string) : strtolower($string);
  }

  /**
   * Multibyte-aware strtoupper with an extension-free fallback.
   */
  public static function mbStrtoupper(string $string): string {
    return static::hasMbstring() ? mb_strtoupper($string) : strtoupper($string);
  }

  /**
   * Multibyte-aware strlen with an extension-free fallback.
   */
  public static function mbStrlen(string $string): int {
    return static::hasMbstring() ? mb_strlen($string) : count(static::mbStrSplit($string));
  }

  /**
   * Multibyte-aware substr with an extension-free fallback.
   */
  public static function mbSubstr(string $string, int $start, ?int $length = NULL): string {
    return static::hasMbstring() ? mb_substr($string, $start, $length) : implode('', array_slice(static::mbStrSplit($string), $start, $length));
  }

  /**
   * Multibyte-aware str_split into single characters with a fallback.
   *
   * @return array<int, string>
   *   The string split into individual characters.
   */
  public static function mbStrSplit(string $string): array {
    // The mbstring polyfill returns FALSE for invalid UTF-8, so only valid
    // input reaches its mb_str_split(). The native extension takes any input,
    // split by mb_internal_encoding().
    if (static::hasMbstring() && (extension_loaded('mbstring') || preg_match('//u', $string) === 1)) {
      return mb_str_split($string);
    }

    // A lead byte takes the bytes it declares and any other byte splits alone,
    // as in mb_str_split(). Invalid UTF-8 still splits.
    preg_match_all('/[\xC2-\xDF].?|[\xE0-\xEF].{0,2}|[\xF0-\xF4].{0,3}|./s', $string, $matches);

    return $matches[0];
  }

  // ===========================================================================
  // INTERNAL HELPERS
  // ===========================================================================

  /**
   * Detect once whether the mbstring functions are available.
   *
   * Uses function_exists() rather than extension_loaded() so a userland
   * mbstring polyfill is honoured when the extension itself is absent.
   */
  protected static function hasMbstring(): bool {
    return static::$mbstring ??= function_exists('mb_strtolower');
  }

  /**
   * Titlecase a single character with an extension-free fallback.
   */
  protected static function mbUcfirstChar(string $string): string {
    return static::hasMbstring() ? mb_convert_case($string, MB_CASE_TITLE) : ucfirst($string);
  }

  /**
   * Multibyte ucfirst.
   */
  protected static function mbUcfirst(string $string): string {
    return static::mbUcfirstChar(static::mbSubstr($string, 0, 1)) . static::mbSubstr($string, 1);
  }

  /**
   * Multibyte lcfirst.
   */
  protected static function mbLcfirst(string $string): string {
    return static::mbStrtolower(static::mbSubstr($string, 0, 1)) . static::mbSubstr($string, 1);
  }

  /**
   * Multibyte ucwords.
   */
  protected static function mbUcwords(string $string, string $separators = " \t\r\n\f\v"): string {
    $chars = static::mbStrSplit($string);
    $count = count($chars);
    $result = '';
    $upper = TRUE;

    foreach ($chars as $i => $char) {
      $result .= $upper ? static::mbUcfirstChar($char) : $char;
      $upper = ($i + 1) < $count && str_contains($separators, $char);
    }

    return $result;
  }

  /**
   * Restrict a string to the strict character set.
   */
  protected static function strict(string $string): string {
    return static::strip($string, '[^a-zA-Z0-9_\- ]', '-_ ');
  }

  /**
   * Add the separator before upper case characters and digit runs.
   *
   * The separator is inserted before each upper case character except the
   * first, and between a non-digit and a following run of digits. The
   * separator is trimmed from both ends of the result.
   */
  protected static function mbAddSeparatorBeforeUpperCaseChar(string $string, string $separator = '_'): string {
    $string = (string) preg_replace_callback('/([^0-9])(\d+)/', static fn(array $matches): string => $matches[1] . $separator . $matches[2], $string);
    $replacements = [];

    foreach (static::mbStrSplit($string) as $i => $char) {
      $lower_case_char = static::mbStrtolower($char);

      if ($lower_case_char !== $char && $i !== 0) {
        $replacements[$char] = $separator . $char;
      }
    }

    $string = str_replace(array_keys($replacements), array_values($replacements), $string);

    return trim($string, $separator);
  }

  /**
   * Sanitise one segment of a Composer package identifier.
   */
  protected static function phpPackageSegment(string $string): string {
    return static::strip(static::mbStrtolower($string), '[^a-z0-9_.-]', '-_');
  }

  /**
   * Format a CSS class name, stripping the characters a class rejects.
   *
   * @param string $string
   *   The string to format.
   * @param string $class
   *   A regex character class matching 1 character to strip.
   * @param string $modifiers
   *   Regex modifiers: 'u' for a class with code points above 0xFF.
   *
   * @return string
   *   The class name.
   */
  protected static function cssClassFilter(string $string, string $class, string $modifiers = ''): string {
    // Each underscore run becomes "__" per pair plus "-" for an odd leftover,
    // so a BEM-style "__" stays intact and a single "_" becomes "-". A
    // placeholder round-trip would corrupt sentinel characters already in the
    // input.
    $string = (string) preg_replace_callback('/_+/', static fn(array $matches): string => str_repeat('__', intdiv(strlen($matches[0]), 2)) . str_repeat('-', strlen($matches[0]) % 2), $string);
    $string = str_replace(' ', '-', $string);
    $string = static::strip($string, $class, '-_', $modifiers);

    return (string) preg_replace(['/^\d/', '/^(-\d)|^(--)/'], ['_', '__'], $string);
  }

  /**
   * Replace each run of characters matching a class with the replacement.
   *
   * An ASCII-only class matches a multibyte character as 1 run of bytes, so
   * byte mode replaces it once and still handles invalid UTF-8. A run holding
   * whitespace, '-' or '_' becomes '-', so a word boundary survives an empty
   * replacement.
   *
   * @param string $string
   *   The string to filter.
   * @param string $class
   *   A regex character class or group matching 1 character to strip.
   * @param string $allowed
   *   The non-empty replacements the output format can contain. Any other
   *   replacement falls back to '-'.
   * @param string $modifiers
   *   Regex modifiers: 'u' for a pattern with code points above 0xFF.
   *
   * @return string
   *   The filtered string.
   */
  protected static function strip(string $string, string $class, string $allowed, string $modifiers = ''): string {
    $replacement = static::$replacement === '' || str_contains($allowed, static::$replacement) ? static::$replacement : '-';

    return (string) preg_replace_callback('/' . $class . '+/' . $modifiers, static fn(array $matches): string => preg_match('/[\s_-]/', $matches[0]) === 1 ? '-' : $replacement, $string);
  }

}

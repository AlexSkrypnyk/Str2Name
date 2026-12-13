<?php

declare(strict_types=1);

namespace AlexSkrypnyk\Str2Name;

/**
 * Convert strings between generic naming formats.
 *
 * Generated from Str2Name.php by build-lite.php. Edit those files, then
 * run 'composer build-lite'.
 *
 * phpcs:disable Drupal.Commenting.DocComment.MissingShort
 */
class Str2NameLite {

  /**
   * Cached availability of the mbstring functions, or NULL until detected.
   */
  protected static ?bool $mbstring = NULL;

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

}

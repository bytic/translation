<?php

namespace Nip\I18n\Message;

use Symfony\Contracts\Translation\TranslatorTrait;

class PluralizationRules
{
    private static $rules = [];

    /**
     * Returns the plural position to use for the given locale and number.
     *
     * @param int    $number The number
     * @param string $locale The locale
     *
     * @return int The plural position
     */
    public static function get($number, $locale)
    {
        if ('pt_BR' === $locale) {
            // temporary set a locale for brazilian
            $locale = 'xbr';
        }

        if (strlen($locale) > 3) {
            $locale = substr($locale, 0, -strlen(strrchr($locale, '_')));
        }

        if (isset(self::$rules[$locale])) {
            $return = call_user_func(self::$rules[$locale], $number);

            if (!is_int($return) || $return < 0) {
                return 0;
            }

            return $return;
        }

        return self::symfonyRules()->position($number, $locale);
    }

    /**
     * @return object
     */
    private static function symfonyRules()
    {
        static $rules = null;

        return $rules ?? $rules = new class () {
            use TranslatorTrait;

            public function position($number, $locale): int
            {
                return $this->getPluralizationRule($number, $locale === 'xbr' ? 'pt_BR' : (string) $locale);
            }
        };
    }

    /**
     * Overrides the default plural rule for a given locale.
     *
     * @param callable $rule   A PHP callable
     * @param string   $locale The locale
     */
    public static function set(callable $rule, $locale)
    {
        if ('pt_BR' === $locale) {
            // temporary set a locale for brazilian
            $locale = 'xbr';
        }

        if (strlen($locale) > 3) {
            $locale = substr($locale, 0, -strlen(strrchr($locale, '_')));
        }

        self::$rules[$locale] = $rule;
    }
}

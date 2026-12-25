<?php

namespace Nip\I18n\Utility;

use Nip\Container\Utility\Container;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 *
 */
class Translator
{
    public static function instance(): ?TranslatorInterface
    {
        try {
            return Container::get('translator');
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function trans()
    {

    }
}

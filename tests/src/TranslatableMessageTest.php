<?php

namespace Nip\I18n\Tests;

use Nip\I18n\Loader\ArrayLoader;
use Nip\I18n\TranslatableMessage;
use Nip\I18n\Translator;
use Symfony\Contracts\Translation\TranslatableInterface;

/**
 *
 */
class TranslatableMessageTest extends AbstractTest
{
    public function test_should_convert_to_string()
    {
        $string = new TranslatableMessage('test');
        self::assertSame('test', (string)$string);
    }

    public function test_trans_uses_locale_for_nested_messages()
    {
        $translator = new Translator('en');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', ['open' => 'Open #{day}', 'day' => 'Monday'], 'en');
        $translator->addResource('array', ['open' => 'Deschis #{day}', 'day' => 'luni'], 'ro');

        $message = new TranslatableMessage('open', ['day' => new TranslatableMessage('day')]);

        self::assertInstanceOf(TranslatableInterface::class, $message);
        self::assertSame('Open Monday', $message->trans($translator));
        self::assertSame('Deschis luni', $message->trans($translator, 'ro'));
    }
}

<?php

namespace Nip\I18n\Tests;

use Nip\I18n\Loader\ArrayLoader;
use Nip\I18n\Loader\PhpFileLoader;
use Nip\I18n\Message\Catalogue\MessageCatalogue;
use Nip\I18n\Translatable\HasTranslations;
use Nip\I18n\Translator;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Class TranslatorTest
 * @package Nip\I18n\Tests
 */
class TranslatorTest extends AbstractTest
{
    public function testSetGetLocale()
    {
        $translator = new Translator('en');
        static::assertEquals('en', $translator->getLocale());

        $translator->setLocale('fr');
        static::assertEquals('fr', $translator->getLocale());
    }

    public function testGetCatalogue()
    {
        $translator = new Translator('en');
        static::assertEquals(new MessageCatalogue('en'), $translator->getCatalogue());

        $translator->setLocale('fr');
        static::assertEquals(new MessageCatalogue('fr'), $translator->getCatalogue('fr'));
    }

    /**
     * @param $expected
     * @param $id
     * @param $translation
     * @param $parameters
     * @param $locale
     * @param $domain
     * @dataProvider getTransDataProvider
     */
    #[DataProvider('getTransDataProvider')]
    public function testTrans($expected, $id, $translation, $parameters, $locale, $domain)
    {
        $translator = new Translator($locale);
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', [(string)$id => $translation], $locale, $domain);

        static::assertEquals($expected, $translator->trans($id, $parameters, $domain, $locale));
        static::assertEquals($expected, $translator->trans($id, $parameters, $domain, ''));
        static::assertEquals($expected, $translator->trans($id, $parameters, $domain, false));
    }

    /**
     * @param $expected
     * @param $id
     * @param $translation
     * @param $parameters
     * @param $locale
     * @param $domain
     * @dataProvider getTransDataProvider
     */
    #[DataProvider('getTransDataProvider')]
    public function testTranslate($expected, $id, $translation, $parameters, $locale, $domain)
    {
        $translator = new Translator('en');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', [(string)$id => $translation], $locale, $domain);

        static::assertEquals($expected, $translator->translate($id, $parameters, $locale));
    }


    public function testTransChoice()
    {
        $translator = new Translator('en');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', [
            'apples' => 'One apple|%count% apples',
            'pears' => '{0} No pears|]0,Inf] #{count} pears in #{place}',
        ], 'en');

        static::assertSame('One apple', $translator->transChoice('apples', 1));
        static::assertSame('3 apples', $translator->transChoice('apples', 3));
        static::assertSame('No pears', $translator->transChoice('pears', 0));
        static::assertSame('5 pears in a box', $translator->transChoice('pears', 5, ['place' => 'a box']));
    }

    public function testDefaultLocale()
    {
        static::assertSame('en', (new Translator())->getLocale());
    }

    public function testMissingResourceUsesFallback()
    {
        $translator = new Translator('ro');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addLoader('php', new PhpFileLoader());
        $translator->setFallbackLocales(['en']);
        $translator->addResource('php', TEST_FIXTURE_PATH . '/languages/missing', 'ro');
        $translator->addResource('array', ['foo' => 'bar'], 'en');

        static::assertSame('bar', $translator->trans('foo'));
    }

    public function testHasTranslationsUsesLanguage()
    {
        $translator = new Translator('en');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', ['books' => ['labels' => ['title' => 'Title']]], 'en');
        $translator->addResource('array', ['books' => ['labels' => ['title' => 'Titlu']]], 'ro');

        $model = new class () {
            use HasTranslations;

            protected function getTranslateRoot()
            {
                return 'books';
            }
        };
        $model->setTranslator($translator);

        static::assertSame('Title', $model->getLabel('title'));
        static::assertSame('Titlu', $model->getLabel('title', [], 'ro'));
    }

    public function testAddResourceAfterTrans()
    {
        $translator = new Translator('fr');
        $translator->addLoader('array', new ArrayLoader());

        $translator->setFallbackLocales(['en']);

        $translator->addResource('array', ['foo' => 'foofoo'], 'en');
        static::assertEquals('foofoo', $translator->trans('foo'));

        $translator->addResource('array', ['bar' => 'foobar'], 'en');
        static::assertEquals('foobar', $translator->trans('bar'));
        static::assertEquals('foofoo', $translator->trans('foo'));
    }

    /**
     * @return array
     */
    public static function getTransDataProvider()
    {
        return [
            ['Symfony est super !', 'Symfony is great!', 'Symfony est super !', [], 'fr', ''],
            ['Symfony est awesome !', 'Symfony is %what%!', 'Symfony est #{what} !', ['what' => 'awesome'], 'fr', '']
        ];
    }
}

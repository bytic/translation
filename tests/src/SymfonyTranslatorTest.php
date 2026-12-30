<?php

namespace Nip\I18n\Tests;

use Nip\Container\Container;
use Nip\I18n\Exception\RuntimeException;
use Nip\I18n\Loader\ArrayLoader;
use Nip\I18n\Loader\PhpFileLoader;
use Nip\I18n\Message\Catalogue\MessageCatalogue;
use Nip\I18n\Message\Formatter\MessageFormatterInterface;
use Nip\I18n\Message\PluralizationRules;
use Nip\I18n\Translator;
use Nip\I18n\TranslatorServiceProvider;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Symfony\Component\Translation\MessageCatalogue as SymfonyMessageCatalogue;
use Symfony\Component\Translation\TranslatorBagInterface;
use Symfony\Contracts\Translation\LocaleAwareInterface;

/**
 * Class SymfonyTranslatorTest
 * @package Nip\I18n\Tests
 */
class SymfonyTranslatorTest extends AbstractTest
{
    public function test_implements_symfony_interfaces()
    {
        $translator = $this->translator(['foo' => 'bar']);

        self::assertInstanceOf(TranslatorBagInterface::class, $translator);
        self::assertInstanceOf(LocaleAwareInterface::class, $translator);
        self::assertInstanceOf(SymfonyMessageCatalogue::class, $translator->getCatalogue());
        self::assertCount(1, $translator->getCatalogues());
    }

    public function test_symfony_placeholders()
    {
        $translator = $this->translator([
            'hello' => 'Hello %name%, name and #{name}',
            'limit' => 'At least {{ limit }} character.|At least {{ limit }} characters.',
        ]);

        self::assertSame(
            'Hello Ana, name and Dan',
            $translator->trans('hello', ['%name%' => 'Ana', 'name' => 'Dan'])
        );
        self::assertSame('At least 1 character.', $translator->trans('limit', ['{{ limit }}' => 1, '%count%' => 1]));
        self::assertSame('At least 3 characters.', $translator->trans('limit', ['{{ limit }}' => 3, '%count%' => 3]));
    }

    public function test_values_are_not_replaced_again()
    {
        $translator = $this->translator(['two' => '#{a} #{b}']);

        self::assertSame('#{b} B', $translator->trans('two', ['a' => '#{b}', 'b' => 'B']));
    }

    /**
     * @requires extension intl
     */
    public function test_icu_messages()
    {
        $translator = new Translator('en');
        $translator->addLoader('array', new ArrayLoader());
        $message = '{count, plural, one {# book} other {# books}} by {author}';
        $translator->addResource('array', ['books' => $message], 'en', 'messages+intl-icu');

        self::assertSame('2 books by Ana', $translator->trans('books', ['count' => 2, 'author' => 'Ana']));
    }

    public function test_symfony_loader()
    {
        $translator = new Translator('en');
        $translator->addLoader('yaml', new YamlFileLoader());
        $translator->addResource('yaml', TEST_FIXTURE_PATH . '/symfony/en/messages.yaml', 'en');

        self::assertSame('Hello Ana', $translator->trans('menu.greeting', ['name' => 'Ana']));
    }

    public function test_service_provider_reads_yaml_and_xliff()
    {
        $provider = new TranslatorServiceProvider();
        $provider->setLanguages(['ro', 'en']);
        $provider->setLanguageDirectory(TEST_FIXTURE_PATH . DIRECTORY_SEPARATOR . 'symfony');
        $provider->setContainer(new Container());
        $provider->register();

        $translator = $provider->getContainer()->get('translator');

        self::assertSame('Day', $translator->trans('day'));
        self::assertSame('Home', $translator->trans('menu.home'));
        self::assertSame('Acasa', $translator->trans('menu.home', [], null, 'ro'));
    }

    public function test_changes_to_a_catalogue_are_kept()
    {
        $translator = $this->translator(['foo' => 'bar']);
        $translator->getCatalogue()->add(['added' => 'yes'], null);
        $translator->addResource('array', ['foo' => 'baz'], 'fr');

        self::assertSame('yes', $translator->trans('added'));
        self::assertSame('baz', $translator->trans('foo', [], null, 'fr'));
    }

    public function test_prepended_resource_does_not_override()
    {
        $translator = $this->translator(['foo' => 'bar']);
        self::assertSame('bar', $translator->trans('foo'));

        $translator->prependResource('array', ['foo' => 'first', 'new' => 'new'], 'en');

        self::assertSame('bar', $translator->trans('foo'));
        self::assertSame('new', $translator->trans('new'));
    }

    public function test_resources_before_a_missing_file_are_kept()
    {
        $translator = $this->translator(['foo' => 'bar']);
        $translator->addLoader('php', new PhpFileLoader());
        $translator->addResource('php', TEST_FIXTURE_PATH . '/missing', 'en');
        $translator->setFallbackLocales(['ro']);

        self::assertSame('bar', $translator->trans('foo'));
    }

    public function test_missing_loader()
    {
        $translator = new Translator('en');
        $translator->addResource('nope', 'file', 'en');

        $this->expectException(RuntimeException::class);
        $translator->trans('foo');
    }

    public function test_custom_formatter()
    {
        $translator = $this->translator(['foo' => 'bar']);
        self::assertSame('bar', $translator->trans('foo'));

        $translator->setFormatter(new class () implements MessageFormatterInterface {
            public function format($message, $locale, array $parameters = [])
            {
                return $locale . ':' . $message;
            }
        });

        self::assertSame('en:bar', $translator->trans('foo'));
    }

    public function test_clone_is_independent()
    {
        $translator = $this->translator(['foo' => 'bar']);
        $translator->trans('foo');

        $clone = clone $translator;
        $clone->addLoader('array', new class () extends ArrayLoader {
            public function load($resource, $locale, $domain = 'messages')
            {
                return new MessageCatalogue($locale, ['messages' => ['foo' => 'clone']]);
            }
        });

        self::assertSame('clone', $clone->trans('foo'));
        self::assertSame('bar', $translator->trans('foo'));
    }

    public function test_plural_rules()
    {
        $positions = static function ($locale) {
            return array_map(static function ($number) use ($locale) {
                return PluralizationRules::get($number, $locale);
            }, [0, 1, 2, 5, 19, 20, 101]);
        };

        self::assertSame([1, 0, 1, 1, 1, 1, 1], $positions('en'));
        self::assertSame([1, 0, 1, 1, 1, 2, 1], $positions('ro_RO'));
        self::assertSame([0, 0, 1, 1, 1, 1, 1], $positions('pt_BR'));
        self::assertSame([2, 0, 1, 2, 2, 2, 0], $positions('ru'));
    }

    protected function translator(array $messages): Translator
    {
        $translator = new Translator('en');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', $messages, 'en');

        return $translator;
    }
}

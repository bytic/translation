<?php

namespace Nip\I18n\Translator\Symfony;

use Nip\I18n\Message\Catalogue\MessageCatalogue;
use Nip\I18n\Translator;
use Symfony\Component\Translation\Exception\NotFoundResourceException;
use Symfony\Component\Translation\Loader\LoaderInterface;
use Symfony\Component\Translation\MessageCatalogue as SymfonyMessageCatalogue;

/**
 * Loads all the resources that the ByTIC translator has for a locale.
 *
 * @internal
 */
class ResourcesLoader implements LoaderInterface
{
    /**
     * @var Translator
     */
    private $translator;

    /**
     * What was loaded before a missing resource was found, by locale.
     *
     * @var MessageCatalogue[]
     */
    private $partials = [];

    public function __construct(Translator $translator)
    {
        $this->translator = $translator;
    }

    /**
     * {@inheritdoc}
     */
    public function load($resource, string $locale, string $domain = 'messages'): SymfonyMessageCatalogue
    {
        $catalogue = new MessageCatalogue($locale);
        try {
            $this->translator->getResourceCollection($locale)->loadIntoCatalogue($this->translator, $catalogue);
        } catch (NotFoundResourceException $exception) {
            $this->partials[$locale] = $catalogue;
            throw $exception;
        }

        return $catalogue;
    }

    public function takePartial(string $locale): ?MessageCatalogue
    {
        $catalogue = $this->partials[$locale] ?? null;
        unset($this->partials[$locale]);

        return $catalogue;
    }
}

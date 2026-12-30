<?php

namespace Nip\I18n\Translator\Symfony;

use Nip\I18n\Message\Catalogue\MessageCatalogue;
use Nip\I18n\Translator;
use Symfony\Component\Translation\Translator as SymfonyTranslator;

/**
 * Symfony's translator, reading the resources, loaders and formatter of the ByTIC translator.
 *
 * @internal
 */
class Engine extends SymfonyTranslator
{
    private const FORMAT = 'bytic';

    /**
     * @var ResourcesLoader
     */
    private $resourcesLoader;

    /**
     * @var array<string, bool>
     */
    private $registered = [];

    public function __construct(Translator $translator)
    {
        parent::__construct('en', new Formatter($translator));

        $this->resourcesLoader = new ResourcesLoader($translator);
        $this->addLoader(self::FORMAT, $this->resourcesLoader);
    }

    /**
     * Tell Symfony that the ByTIC translator has resources for this locale.
     */
    public function registerLocale(string $locale): void
    {
        if (!isset($this->registered[$locale])) {
            $this->registered[$locale] = true;
            $this->addResource(self::FORMAT, $locale, $locale);
        }
    }

    public function hasCatalogue(string $locale): bool
    {
        return isset($this->catalogues[$locale]);
    }

    public function removeCatalogue(string $locale): void
    {
        unset($this->catalogues[$locale]);
    }

    public function resetCatalogues(): void
    {
        $this->catalogues = [];
    }

    /**
     * {@inheritdoc}
     */
    protected function initializeCatalogue(string $locale): void
    {
        parent::initializeCatalogue($locale);

        // The ByTIC translator has always returned its own catalogue class
        $this->catalogues[$locale] = MessageCatalogue::fromSymfony($this->catalogues[$locale]);

        $partial = $this->resourcesLoader->takePartial($locale);
        if ($partial !== null) {
            $this->catalogues[$locale]->addCatalogue($partial);
        }
    }
}

<?php

namespace Nip\I18n\Translator\Traits;

use Nip\I18n\Message\Catalogue\MessageCatalogue;
use Nip\I18n\Message\Catalogue\MessageCatalogueInterface;
use Nip\I18n\Translator\Symfony\Engine;
use Symfony\Component\Translation\MessageCatalogueInterface as SymfonyMessageCatalogueInterface;

/**
 * The catalogues are loaded and kept by Symfony's translator.
 *
 * @package Nip\I18n\Translator\Traits
 */
trait HasCataloguesTrait
{
    /**
     * @var Engine|null
     */
    private $engine = null;

    /**
     * @param null|string $locale
     * @return MessageCatalogue|MessageCatalogueInterface
     */
    public function getCatalogue($locale = null): SymfonyMessageCatalogueInterface
    {
        return $this->engine()->getCatalogue($this->checkValidLocale($locale));
    }

    /**
     * The catalogues loaded so far.
     *
     * @return MessageCatalogue[]
     */
    public function getCatalogues(): array
    {
        return $this->engine()->getCatalogues();
    }

    /**
     * @param $locale
     * @return bool
     */
    public function hasCatalogue($locale)
    {
        return $this->engine !== null && $this->engine->hasCatalogue((string) $locale);
    }

    /**
     * @param $locale
     */
    public function removeCatalogue($locale)
    {
        if ($this->engine !== null) {
            $this->engine->removeCatalogue((string) $locale);
        }
    }

    public function resetCatalogues()
    {
        if ($this->engine !== null) {
            $this->engine->resetCatalogues();
        }
    }

    private function engine(): Engine
    {
        if ($this->engine === null) {
            $this->engine = new Engine($this);
            $this->engine->setFallbackLocales($this->getFallbackLocales());
            foreach ($this->getAvailableResourceLocales() as $locale) {
                $this->engine->registerLocale((string) $locale);
            }
        }

        return $this->engine;
    }

    public function __clone()
    {
        // The engine points to the original translator
        $this->engine = null;
    }
}

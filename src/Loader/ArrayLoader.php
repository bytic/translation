<?php

namespace Nip\I18n\Loader;

use Nip\I18n\Message\Catalogue\MessageCatalogue;
use Nip\I18n\Message\Catalogue\MessageCatalogueInterface;
use Symfony\Component\Translation\Loader\ArrayLoader as SymfonyArrayLoader;

class ArrayLoader implements LoaderInterface
{
    /**
     * {@inheritdoc}
     */
    public function load($resource, $locale, $domain = MessageCatalogueInterface::DEFAULT_DOMAIN)
    {
        $catalogue = new MessageCatalogue($locale);
        $catalogue->addCatalogue(
            (new SymfonyArrayLoader())->load($resource, (string) $locale, $catalogue->checkDomain($domain))
        );

        return $catalogue;
    }
}

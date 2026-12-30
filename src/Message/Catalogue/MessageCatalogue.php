<?php

namespace Nip\I18n\Message\Catalogue;

use Symfony\Component\Translation\MessageCatalogue as SymfonyMessageCatalogue;
use Symfony\Component\Translation\MessageCatalogueInterface as SymfonyMessageCatalogueInterface;

/**
 * Symfony's catalogue, which also accepts an empty domain (null, false or "") for the default one.
 *
 * @package Nip\I18n\Message\Catalogue
 */
class MessageCatalogue extends SymfonyMessageCatalogue implements MessageCatalogueInterface, MetadataAwareInterface
{
    /**
     * @param string|null $locale The locale
     * @param array $messages An array of messages classified by domain
     */
    public function __construct(?string $locale, array $messages = [])
    {
        parent::__construct((string) $locale, $messages);
    }

    /**
     * Copy a Symfony catalogue, together with its fallback catalogues.
     */
    public static function fromSymfony(SymfonyMessageCatalogueInterface $source): self
    {
        $catalogue = new self($source->getLocale());
        $catalogue->addCatalogue($source);

        $fallback = $source->getFallbackCatalogue();
        if ($fallback !== null) {
            $catalogue->addFallbackCatalogue(self::fromSymfony($fallback));
        }

        return $catalogue;
    }

    /**
     * {@inheritdoc}
     */
    public function set($id, $translation, $domain = self::DEFAULT_DOMAIN): void
    {
        parent::set((string) $id, (string) $translation, $this->checkDomain($domain));
    }

    /**
     * {@inheritdoc}
     */
    public function has($id, $domain = self::DEFAULT_DOMAIN): bool
    {
        return parent::has((string) $id, $this->checkDomain($domain));
    }

    /**
     * {@inheritdoc}
     */
    public function defines($id, $domain = self::DEFAULT_DOMAIN): bool
    {
        return parent::defines((string) $id, $this->checkDomain($domain));
    }

    /**
     * {@inheritdoc}
     */
    public function get($id, $domain = self::DEFAULT_DOMAIN): string
    {
        return parent::get((string) $id, $this->checkDomain($domain));
    }

    /**
     * {@inheritdoc}
     */
    public function replace($messages, $domain = self::DEFAULT_DOMAIN): void
    {
        parent::replace($messages, $this->checkDomain($domain));
    }

    /**
     * {@inheritdoc}
     */
    public function add($messages, $domain = self::DEFAULT_DOMAIN): void
    {
        parent::add($messages, $this->checkDomain($domain));
    }

    /**
     * @param mixed $domain
     * @return string
     */
    public function checkDomain($domain = self::DEFAULT_DOMAIN)
    {
        return empty($domain) ? self::DEFAULT_DOMAIN : (string) $domain;
    }
}

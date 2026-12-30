<?php

namespace Nip\I18n\Message\Catalogue;

use Symfony\Component\Translation\MessageCatalogueInterface as SymfonyMessageCatalogueInterface;

/**
 * Interface MessageCatalogueInterface
 * @package Nip\I18n\Message\Catalogue
 */
interface MessageCatalogueInterface extends SymfonyMessageCatalogueInterface
{
    public const DEFAULT_DOMAIN = 'messages';
}

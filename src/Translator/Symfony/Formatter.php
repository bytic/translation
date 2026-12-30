<?php

namespace Nip\I18n\Translator\Symfony;

use Nip\I18n\Translator;
use Symfony\Component\Translation\Formatter\IntlFormatter;
use Symfony\Component\Translation\Formatter\IntlFormatterInterface;
use Symfony\Component\Translation\Formatter\MessageFormatterInterface;

/**
 * Lets Symfony's translator use the formatter of the ByTIC translator.
 *
 * @internal
 */
class Formatter implements MessageFormatterInterface, IntlFormatterInterface
{
    /**
     * @var Translator
     */
    private $translator;

    /**
     * @var IntlFormatter|null
     */
    private $intlFormatter = null;

    public function __construct(Translator $translator)
    {
        $this->translator = $translator;
    }

    /**
     * {@inheritdoc}
     */
    public function format(string $message, string $locale, array $parameters = []): string
    {
        return $this->translator->getFormatter()->format($message, $locale, $parameters);
    }

    /**
     * {@inheritdoc}
     */
    public function formatIntl(string $message, string $locale, array $parameters = []): string
    {
        $this->intlFormatter = $this->intlFormatter ?? new IntlFormatter();

        return $this->intlFormatter->formatIntl($message, $locale, $parameters);
    }
}

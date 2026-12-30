<?php

namespace Nip\I18n\Message\Formatter;

use Nip\I18n\Message\MessageSelector;
use Symfony\Component\Translation\IdentityTranslator;

/**
 * @author Abdellatif Ait boudad <a.aitboudad@gmail.com>
 */
class MessageFormatter implements MessageFormatterInterface, ChoiceMessageFormatterInterface
{
    protected $selector;

    protected $variableFormat = '#{%s}';

    /**
     * @param MessageSelector $selector The message selector for pluralization
     */
    public function __construct(?MessageSelector $selector = null)
    {
        $this->selector = $selector ?: new MessageSelector();
    }

    /**
     * {@inheritdoc}
     */
    public function format($message, $locale, array $parameters = [])
    {
        $formatted = $this->formatParameters($parameters);

        // Symfony code passes the whole placeholder as the name, such as %name% or {{ limit }}
        foreach ($parameters as $name => $value) {
            if (is_string($name) && preg_match('/^[^\w\s]/u', $name)) {
                $formatted[$name] = $value;
            }
        }

        // As in Symfony, a numeric %count% chooses the plural form
        if (isset($parameters['%count%']) && is_numeric($parameters['%count%'])) {
            return (new IdentityTranslator())->trans((string) $message, $formatted, null, $locale ?: 'en');
        }

        return $this->replaceParameters($message, $formatted);
    }

    /**
     * {@inheritdoc}
     */
    public function choiceFormat($message, $number, $locale, array $parameters = [])
    {
        $message = $this->selector->choose($message, (int)$number, $locale);
        $message = strtr($message, ['%count%' => $parameters['count'] ?? $number]);

        return $this->format($message, $locale, array_merge(['count' => $number], $parameters));
    }

    protected function formatParameters($parameters)
    {
        $return = [];
        foreach ($parameters as $key => $value) {
            $key = sprintf($this->variableFormat, $key);
            $return[$key] = $value;
        }
        return $return;
    }

    protected function replaceParameters($message, array $parameters = [])
    {
        return strtr($message, $parameters);
    }
}

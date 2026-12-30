# ByTIC Translation

The translator of the ByTIC framework. Since 2.2 it runs on Symfony's translator.

## Usage

```php
translator()->trans('greeting', ['name' => 'Ana']);   // "Hello #{name}" becomes "Hello Ana"
translator()->trans('day', [], null, 'ro');           // another language
translator()->transChoice('apples', 3);               // "One apple|%count% apples" becomes "3 apples"
```

`Nip\I18n\Translator` implements Symfony's `TranslatorInterface`, `TranslatorBagInterface` and
`LocaleAwareInterface`, so it can be given to Symfony code such as the validator or Twig's translation extension.

## Placeholders

`#{name}` is filled from the parameter `name`. Symfony placeholders work too when the parameter has the whole name:
`['%name%' => 'Ana']` or `['{{ limit }}' => 5]`. A numeric `%count%` parameter chooses the plural form.

ICU messages work in domains that end in `+intl-icu`, as in Symfony. They need the `intl` extension.

## Files

The service provider reads the folder of each language in `app.locale.enabled`:

- all `.php` files that return an array, including those in subfolders
- `.yaml`, `.yml`, `.xlf` and `.xliff` files. YAML needs `symfony/yaml`.

All of them go in the default domain. In YAML, put quotes around messages with `#{name}`, because `#` starts a comment.

`addLoader()` also accepts any Symfony loader.

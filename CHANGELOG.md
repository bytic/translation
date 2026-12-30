# Changelog
All notable changes to this project will be documented in this file, in reverse chronological order by release.

## 2.2.0

### Added
- `.yaml`, `.yml`, `.xlf` and `.xliff` files in the language folders
- Symfony placeholders (`%name%`, `{{ limit }}`), plural forms from `%count%`, and ICU messages
- `addLoader()` accepts Symfony loaders
- `Translator` implements Symfony's `TranslatorBagInterface` and `LocaleAwareInterface`

### Changed
- `Translator` runs on `symfony/translation`. The catalogue, the exceptions, the array loader and the plural rules
  extend or call Symfony's classes.
- PHP 8.0 is the minimum version (`symfony/finder` already required it)
- A language with a region also uses the parent languages that Symfony knows: `en_GB` uses `en_001`, then `en`
- Negative numbers choose the same plural form as positive ones: `-1` is singular
- A circular fallback catalogue throws Symfony's `LogicException`

### Removed
- The traits in `Nip\I18n\Message\Catalogue\Traits`, and `setLocale()` and `setMessages()` of the catalogue

## 0.0.3 

### Changed
- Make Nip_Collection extend Nip\Collection

## 0.0.2 

### Added
- AutoLoaderServiceProvider
- DispatcherServiceProvider
- RouterServiceProvider

### Changed
- Make Request extend Symfony Request

### Deprecated
- rename all Autoloader -> AutoLoader.
- rename Application dispatch() -> handleRequest().
- rename Application preDispatch() -> preHandleRequest().
- rename Application postDispatch() -> postDispatch().

### Removed
- FrontController

### Fixed
- Nothing.
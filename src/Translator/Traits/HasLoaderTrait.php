<?php

namespace Nip\I18n\Translator\Traits;

use Nip\I18n\Loader\LoaderInterface;
use Symfony\Component\Translation\Loader\LoaderInterface as SymfonyLoaderInterface;

trait HasLoaderTrait
{
    /**
     * @var LoaderInterface[]|SymfonyLoaderInterface[]
     */
    protected $loaders = [];

    /**
     * Adds a Loader.
     *
     * @param string $format The name of the loader (@see addResource())
     * @param LoaderInterface|SymfonyLoaderInterface $loader A ByTIC or Symfony loader
     */
    public function addLoader($format, LoaderInterface|SymfonyLoaderInterface $loader)
    {
        $this->loaders[$format] = $loader;
    }

    /**
     * @param string $format
     * @return bool
     */
    public function hasLoader($format)
    {
        return isset($this->loaders[$format]);
    }

    /**
     * @param $format
     * @return LoaderInterface|SymfonyLoaderInterface
     */
    public function getLoader($format)
    {
        return $this->loaders[$format];
    }

    /**
     * Gets the loaders.
     *
     * @return array LoaderInterface[]
     */
    public function getLoaders()
    {
        return $this->loaders;
    }
}

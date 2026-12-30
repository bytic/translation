<?php

namespace Nip\I18n\Tests\Resource;

use Nip\I18n\Message\Catalogue\MessageCatalogueInterface;
use Nip\I18n\Resource\ResourceFactory;
use Nip\I18n\Tests\AbstractTest;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 *
 */
class ResourceFactoryTest extends AbstractTest
{
    /**
     * @dataProvider getEmptyValuesProvider
     */
    #[DataProvider('getEmptyValuesProvider')]
    public function testCreateWithEmptyValues($domain)
    {
        $resource = ResourceFactory::create('trans.php', 'php', $domain);

        self::assertEquals(MessageCatalogueInterface::DEFAULT_DOMAIN, $resource->getDomain());
    }

    public function testToStringIsUnique()
    {
        $resource = ResourceFactory::create('trans.php', 'php');

        self::assertSame((string) $resource, (string) ResourceFactory::create('trans.php', 'php'));
        self::assertNotSame((string) $resource, (string) ResourceFactory::create('other.php', 'php'));
        self::assertNotSame(
            (string) ResourceFactory::create(['a' => 'b'], 'array'),
            (string) ResourceFactory::create(['a' => 'c'], 'array')
        );
    }

    public static function getEmptyValuesProvider(): array
    {
        return [
            [null],
            [false],
            [0],
            [''],
        ];
    }
}

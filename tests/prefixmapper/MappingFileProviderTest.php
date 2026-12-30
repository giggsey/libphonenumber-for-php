<?php

declare(strict_types=1);

namespace libphonenumber\Tests\prefixmapper;

use libphonenumber\prefixmapper\MappingFileProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

class MappingFileProviderTest extends TestCase
{
    public function testLanguagesWithoutDataAreNotKept(): void
    {
        $provider = new MappingFileProvider(['en' => [1, 44]]);

        self::assertSame('en\En_44', $provider->getFileName('4420', 'en', '', ''));
        self::assertSame('', $provider->getFileName('4420', 'xx', '', ''));
        self::assertSame('', $provider->getFileName('4420', 'yy', '', ''));

        $kept = (new ReflectionProperty($provider, 'prefixesByLanguage'))->getValue($provider);
        self::assertSame(['en' => [1 => true, 44 => true]], $kept);
    }
}

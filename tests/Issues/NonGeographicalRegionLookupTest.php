<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\TestCase;

/**
 * Asking for region "001" with the calling code of a country must give an empty or negative result,
 * as in Java, not a RuntimeException about a missing metadata file.
 */
class NonGeographicalRegionLookupTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    public function testCallingCodeOfACountry(): void
    {
        self::assertFalse($this->phoneUtil->isValidNumberForRegion($this->phoneUtil->parse('+442070313000'), '001'));
        self::assertNull($this->phoneUtil->getMetadataForNonGeographicalRegion(44));
        self::assertSame([], $this->phoneUtil->getSupportedTypesForNonGeoEntity(44));
        self::assertNull($this->phoneUtil->getExampleNumberForNonGeoEntity(44));
    }

    public function testCallingCodeOfANonGeographicalEntity(): void
    {
        self::assertTrue($this->phoneUtil->isValidNumberForRegion($this->phoneUtil->parse('+80012345678'), '001'));
        self::assertNotNull($this->phoneUtil->getExampleNumberForNonGeoEntity(800));
    }
}

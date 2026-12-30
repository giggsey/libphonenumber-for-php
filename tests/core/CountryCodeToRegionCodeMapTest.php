<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\CountryCodeToRegionCodeMap;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\TestCase;

/**
 * The constants repeat what the map and the metadata say, so check that they still agree.
 */
class CountryCodeToRegionCodeMapTest extends TestCase
{
    public function testRegionsMatchTheMap(): void
    {
        $regions = [];
        $nonGeographical = [];
        foreach (CountryCodeToRegionCodeMap::COUNTRY_CODE_TO_REGION_CODE_MAP as $countryCode => $regionCodes) {
            if ($regionCodes === [PhoneNumberUtil::REGION_CODE_FOR_NON_GEO_ENTITY]) {
                $nonGeographical[] = $countryCode;
            } else {
                $regions = [...$regions, ...$regionCodes];
            }
        }

        self::assertSame(array_fill_keys($regions, true), CountryCodeToRegionCodeMap::SUPPORTED_REGIONS);
        self::assertSame($nonGeographical, CountryCodeToRegionCodeMap::NON_GEOGRAPHICAL_COUNTRY_CODES);
    }

    public function testPhoneNumberUtilSupportsTheRegions(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();

        self::assertSame(array_keys(CountryCodeToRegionCodeMap::SUPPORTED_REGIONS), $phoneUtil->getSupportedRegions());
        self::assertSame(CountryCodeToRegionCodeMap::NON_GEOGRAPHICAL_COUNTRY_CODES, $phoneUtil->getSupportedGlobalNetworkCallingCodes());

        // The constants are only for the map of this library.
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance('libphonenumber\data\PhoneNumberMetadata_', [1 => ['US', 'CA'], 44 => ['GB'], 800 => ['001']]);
        PhoneNumberUtil::resetInstance();

        self::assertSame(['US', 'CA', 'GB'], $phoneUtil->getSupportedRegions());
        self::assertSame([800], $phoneUtil->getSupportedGlobalNetworkCallingCodes());
        self::assertNotNull($phoneUtil->getMetadataForRegion('CA'));
        self::assertNull($phoneUtil->getMetadataForRegion('FR'));
    }

    public function testLeadingDigitsMatchTheMetadata(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();

        $leadingDigits = [];
        foreach ($phoneUtil->getSupportedRegions() as $regionCode) {
            $metadata = $phoneUtil->getMetadataForRegion($regionCode);
            self::assertNotNull($metadata);
            if ($metadata->hasLeadingDigits()) {
                $leadingDigits[$regionCode] = $metadata->getLeadingDigits();
            }
        }

        self::assertEquals($leadingDigits, CountryCodeToRegionCodeMap::LEADING_DIGITS);
        PhoneNumberUtil::resetInstance();
    }
}

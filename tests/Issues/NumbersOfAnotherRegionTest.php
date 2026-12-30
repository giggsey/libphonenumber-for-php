<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\NumberFormat;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberToTimeZonesMapper;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\ShortNumberCost;
use libphonenumber\ShortNumberInfo;
use PHPUnit\Framework\TestCase;

/**
 * Numbers that do not belong to the region they are used with, and numbers with an extension.
 */
class NumbersOfAnotherRegionTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        ShortNumberInfo::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    private static function number(int $countryCode, string $nationalNumber): PhoneNumber
    {
        return (new PhoneNumber())->setCountryCode($countryCode)->setNationalNumber($nationalNumber);
    }

    public function testShortNumberWithTheCallingCodeOfAnotherCountry(): void
    {
        $shortInfo = ShortNumberInfo::getInstance();

        self::assertTrue($shortInfo->isValidShortNumberForRegion(self::number(1, '911'), 'us'));
        self::assertFalse($shortInfo->isValidShortNumberForRegion(self::number(33, '911'), 'US'));

        self::assertTrue($shortInfo->isPossibleShortNumberForRegion(self::number(1, '911'), 'US'));
        self::assertFalse($shortInfo->isPossibleShortNumberForRegion(self::number(33, '911'), 'US'));

        self::assertSame(ShortNumberCost::TOLL_FREE, $shortInfo->getExpectedCostForRegion(self::number(1, '911'), 'US'));
        self::assertSame(ShortNumberCost::UNKNOWN_COST, $shortInfo->getExpectedCostForRegion(self::number(33, '911'), 'US'));

        self::assertTrue($shortInfo->isSmsServiceForRegion(self::number(1, '24777'), 'US'));
        self::assertFalse($shortInfo->isSmsServiceForRegion(self::number(33, '24777'), 'US'));

        self::assertTrue($shortInfo->isCarrierSpecificForRegion(self::number(1, '611'), 'US'));
        self::assertFalse($shortInfo->isCarrierSpecificForRegion(self::number(33, '611'), 'US'));
    }

    public function testFormatWithExtension(): void
    {
        $number = self::number(54, '1123456789')->setExtension('12');
        $format = (new NumberFormat())->setPattern('(\d{2})(\d{4})(\d{4})')->setFormat('$1/$2/$3');

        self::assertSame('11/2345/6789 ext. 12', $this->phoneUtil->formatByPattern($number, PhoneNumberFormat::NATIONAL, [$format]));
        self::assertStringEndsWith(' ext. 12', $this->phoneUtil->formatNationalNumberWithCarrierCode($number, '15'));
        self::assertSame(2, $this->phoneUtil->getLengthOfNationalDestinationCode($number));

        // An unknown calling code: the number is not formatted
        self::assertSame(
            '1123456789',
            $this->phoneUtil->formatByPattern(self::number(999, '1123456789'), PhoneNumberFormat::INTERNATIONAL, [$format])
        );
    }

    public function testTimeZones(): void
    {
        $mapper = PhoneNumberToTimeZonesMapper::getInstance();

        self::assertSame(['America/New_York'], $mapper->getTimeZonesForNumber(self::number(1, '2123456789')));
        self::assertSame(['America/New_York'], $mapper->getTimeZonesForGeographicalNumber(self::number(1, '2123456789')));
        // Not a valid number, but it starts with the area code of New York
        self::assertSame(['Etc/Unknown'], $mapper->getTimeZonesForNumber(self::number(1, '212')));
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\CountryCodeSource;
use libphonenumber\geocoding\PhoneNumberOfflineGeocoder;
use libphonenumber\Leniency;
use libphonenumber\MatchType;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberMatcher;
use libphonenumber\PhoneNumberToCarrierMapper;
use libphonenumber\PhoneNumberToTimeZonesMapper;
use libphonenumber\PhoneNumberType;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\ShortNumberCost;
use libphonenumber\ShortNumberInfo;
use libphonenumber\ValidationResult;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * Numbers with fields that are not set must give an empty or negative result, not a TypeError. They
 * do not come from parse(), but they can be built by hand.
 */
class IncompleteInputTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    /**
     * @return array<string, array{PhoneNumber, string}>
     */
    public static function numbersWithoutCountryCode(): array
    {
        return [
            'empty' => [new PhoneNumber(), ''],
            'national number only' => [(new PhoneNumber())->setNationalNumber('2070313000'), '2070313000'],
            'valid with calling code 1' => [(new PhoneNumber())->setNationalNumber('6502530000'), '6502530000'],
            'short number with calling code 1' => [(new PhoneNumber())->setNationalNumber('911'), '911'],
        ];
    }

    #[DataProvider('numbersWithoutCountryCode')]
    public function testUtilWithoutCountryCode(PhoneNumber $number, string $national): void
    {
        self::assertSame(PhoneNumberType::UNKNOWN, $this->phoneUtil->getNumberType($number));
        self::assertFalse($this->phoneUtil->isNumberGeographical($number));
        self::assertFalse($this->phoneUtil->isPossibleNumber($number));
        self::assertSame(ValidationResult::INVALID_COUNTRY_CODE, $this->phoneUtil->isPossibleNumberWithReason($number));
        self::assertSame($national, $this->phoneUtil->formatInOriginalFormat($number, 'GB'));
        self::assertSame($national, $this->phoneUtil->formatOutOfCountryCallingNumber($number, 'GB'));
        self::assertSame($national, $this->phoneUtil->formatOutOfCountryKeepingAlphaChars($number, 'GB'));
        self::assertSame($national, $this->phoneUtil->formatNationalNumberWithCarrierCode($number, '15'));
        self::assertSame($national, $this->phoneUtil->formatNationalNumberWithPreferredCarrierCode($number, '15'));
        self::assertSame($national, $this->phoneUtil->formatByPattern($number, PhoneNumberFormat::NATIONAL, []));
        self::assertSame('', $this->phoneUtil->formatNumberForMobileDialing($number, 'GB', true));
        self::assertFalse($this->phoneUtil->truncateTooLongNumber($number));
    }

    #[DataProvider('numbersWithoutCountryCode')]
    public function testMappersAndShortNumbersWithoutCountryCode(PhoneNumber $number, string $national): void
    {
        self::assertSame('', PhoneNumberToCarrierMapper::getInstance()->getNameForNumber($number, 'en'));
        self::assertSame('', PhoneNumberToCarrierMapper::getInstance()->getNameForValidNumber($number, 'en'));
        self::assertSame('', PhoneNumberOfflineGeocoder::getInstance()->getDescriptionForNumber($number, 'en'));
        self::assertSame(
            [PhoneNumberToTimeZonesMapper::UNKNOWN_TIMEZONE],
            PhoneNumberToTimeZonesMapper::getInstance()->getTimeZonesForNumber($number)
        );

        $shortNumberInfo = ShortNumberInfo::getInstance();
        self::assertSame(ShortNumberCost::UNKNOWN_COST, $shortNumberInfo->getExpectedCost($number));
        self::assertSame(ShortNumberCost::UNKNOWN_COST, $shortNumberInfo->getExpectedCostForRegion($number, 'GB'));
        self::assertFalse($shortNumberInfo->isValidShortNumber($number));
        self::assertFalse($shortNumberInfo->isValidShortNumberForRegion($number, 'GB'));
        self::assertFalse($shortNumberInfo->isPossibleShortNumber($number));
        self::assertFalse($shortNumberInfo->isPossibleShortNumberForRegion($number, 'GB'));
        self::assertFalse($shortNumberInfo->isCarrierSpecific($number));
        self::assertFalse($shortNumberInfo->isCarrierSpecificForRegion($number, 'GB'));
        self::assertFalse($shortNumberInfo->isSmsServiceForRegion($number, 'GB'));
    }

    public function testCarrierNameWithCountryCodeZero(): void
    {
        $number = (new PhoneNumber())->setCountryCode(0)->setNationalNumber('22123456');

        self::assertSame('', PhoneNumberToCarrierMapper::getInstance()->getNameForValidNumber($number, 'en'));
    }

    public function testIsNumberMatchWithMissingFields(): void
    {
        $empty = new PhoneNumber();
        $number = $this->phoneUtil->parse('+442070313001');
        $withoutCountryCode = (new PhoneNumber())->setNationalNumber('2070313001');

        self::assertSame(MatchType::NO_MATCH, $this->phoneUtil->isNumberMatch($empty, $number));
        self::assertSame(MatchType::NSN_MATCH, $this->phoneUtil->isNumberMatch($withoutCountryCode, $number));
        self::assertSame(MatchType::NSN_MATCH, $this->phoneUtil->isNumberMatch($withoutCountryCode, '2070313001'));
    }

    public function testTruncateWithoutNationalNumber(): void
    {
        self::assertFalse($this->phoneUtil->truncateTooLongNumber((new PhoneNumber())->setCountryCode(44)));
    }

    public function testCarrierMapperWithNullNamespace(): void
    {
        self::assertSame(PhoneNumberToCarrierMapper::getInstance(), PhoneNumberToCarrierMapper::getInstance(null));
    }

    public function testNationalPrefixCheckWithoutRawInput(): void
    {
        $number = $this->phoneUtil->parse('+442070313000')
            ->setCountryCodeSource(CountryCodeSource::FROM_DEFAULT_COUNTRY);

        self::assertFalse(PhoneNumberMatcher::isNationalPrefixPresentIfRequired($number, $this->phoneUtil));
    }

    #[RunInSeparateProcess]
    public function testLeniencyBeforeAnyMatcherWasCreated(): void
    {
        $phoneUtil = PhoneNumberUtil::getInstance();
        $number = $phoneUtil->parse('+442070313000');

        self::assertFalse(Leniency::STRICT_GROUPING()::verify($number, '+44 2 0703 13000', $phoneUtil));
    }

    public function testEqualsTreatsUnsetItalianLeadingZeroAsFalse(): void
    {
        $number = $this->phoneUtil->parse('+442070313000');
        $other = $this->phoneUtil->parse('+442070313000')->setItalianLeadingZero(false);

        self::assertTrue($number->equals($other));
        self::assertFalse($number->equals($other->setItalianLeadingZero(true)));
    }
}

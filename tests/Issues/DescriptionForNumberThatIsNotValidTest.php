<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\geocoding\PhoneNumberOfflineGeocoder;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberToCarrierMapper;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * getDescriptionForValidNumber() does not check the number. As in Java, a number that is not valid
 * still gets the description of its prefix, or the name of the only country of its calling code.
 */
class DescriptionForNumberThatIsNotValidTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    private PhoneNumberOfflineGeocoder $geocoder;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        PhoneNumberOfflineGeocoder::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
        $this->geocoder = PhoneNumberOfflineGeocoder::getInstance();
    }

    /**
     * @return array<string, array{string, string|null, string}>
     */
    public static function numbers(): array
    {
        return [
            'too long, United Kingdom' => ['+4412123456788', null, 'Birmingham'],
            'too long, Australia' => ['+61291621234999', null, 'Sydney'],
            'too long, Italy' => ['+3902366183001234', null, 'Milan'],
            'too long, Argentina, with the mobile token' => ['+5491187654321999', null, 'Buenos Aires'],
            'no area, only country of the calling code' => ['+41999999999', null, 'Switzerland'],
            'no description for the prefix' => ['+12001234567', null, ''],
            'user in another region, calling code of one country' => ['+5491187654321999', 'GB', 'Argentina'],
            'user in another region, calling code of several countries' => ['+4412123456788', 'US', ''],
            'user in a region of the calling code' => ['+4412123456788', 'GB', ''],
            'valid number' => ['+16502530000', null, 'Mountain View, CA'],
            'valid number, user in another region' => ['+16502530000', 'GB', 'United States'],
        ];
    }

    #[DataProvider('numbers')]
    public function testDescriptionForValidNumber(string $number, ?string $userRegion, string $expected): void
    {
        self::assertSame(
            $expected,
            $this->geocoder->getDescriptionForValidNumber($this->phoneUtil->parse($number), 'en', $userRegion)
        );
    }

    public function testNumberThatIsNotValidHasNoDescriptionWhenItIsChecked(): void
    {
        self::assertSame('', $this->geocoder->getDescriptionForNumber($this->phoneUtil->parse('+4412123456788'), 'en'));
    }

    public function testNumberWithoutCountryCode(): void
    {
        $number = new PhoneNumber();
        $number->setNationalNumber('2012345678');

        self::assertSame('', $this->geocoder->getDescriptionForValidNumber($number, 'en'));
        self::assertSame('', $this->geocoder->getDescriptionForValidNumber($number, 'en', 'US'));
    }

    public function testUnknownCallingCodeIsNotCompletedFromTheNationalNumber(): void
    {
        $number = new PhoneNumber();
        $number->setCountryCode(4);

        // London and a mobile number of Three, if 4 was read as the start of 44
        $number->setNationalNumber('42070313000');
        self::assertSame('', $this->geocoder->getDescriptionForValidNumber($number, 'en'));

        $number->setNationalNumber('47400123456');
        self::assertSame('', PhoneNumberToCarrierMapper::getInstance()->getNameForValidNumber($number, 'en'));
    }
}

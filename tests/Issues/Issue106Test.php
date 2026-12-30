<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\geocoding\PhoneNumberOfflineGeocoder;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function pack;

class Issue106Test extends TestCase
{
    private static PhoneNumber $TW_Number1;
    protected PhoneNumberOfflineGeocoder $geocoder;

    public static function setUpBeforeClass(): void
    {
        self::$TW_Number1 = new PhoneNumber();
        self::$TW_Number1->setCountryCode(886)->setNationalNumber('223113731');
    }

    public function setUp(): void
    {
        PhoneNumberOfflineGeocoder::resetInstance();
        $this->geocoder = PhoneNumberOfflineGeocoder::getInstance();
    }

    public function testGeocoderForZh(): void
    {
        self::assertSame('Taipei', $this->geocoder->getDescriptionForNumber(self::$TW_Number1, 'en'));

        self::assertSame(
            pack('H*', 'e58fb0') . pack('H*', 'e58c97'),
            $this->geocoder->getDescriptionForNumber(self::$TW_Number1, 'zh_CN')
        );

        self::assertSame(
            pack('H*', 'e887ba') . pack('H*', 'e58c97'),
            $this->geocoder->getDescriptionForNumber(self::$TW_Number1, 'zh_TW')
        );
    }

    #[DataProvider('traditionalChineseLocales')]
    public function testGeocoderFallsBackToChineseMap(string $locale): void
    {
        $beijingNumber = PhoneNumberUtil::getInstance()->parse('+861066112345');

        self::assertSame('北京市', $this->geocoder->getDescriptionForNumber($beijingNumber, $locale));
        self::assertSame('臺北', $this->geocoder->getDescriptionForNumber(self::$TW_Number1, $locale));
    }

    /** @return iterable<string, array{string}> */
    public static function traditionalChineseLocales(): iterable
    {
        yield 'Taiwan' => ['zh-TW'];
        yield 'Hong Kong' => ['zh-HK'];
        yield 'Macao' => ['zh-MO'];
    }
}

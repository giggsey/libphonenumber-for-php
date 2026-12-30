<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\geocoding\PhoneNumberOfflineGeocoder;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The name of the country comes from the language that Java's Locale#getDisplayCountry() uses:
 * Traditional Chinese for Taiwan, Hong Kong and Macau, the newer code of an old language code,
 * and English when the language has no name for the country.
 */
class CountryNameLanguageTest extends TestCase
{
    /**
     * @return array<string, array{string, string, string}>
     */
    public static function countryNames(): array
    {
        return [
            'Taiwan, underscore' => ['+16502530000', 'zh_TW', '美國'],
            'Taiwan, hyphen' => ['+16502530000', 'zh-TW', '美國'],
            'Taiwan, lower case' => ['+16502530000', 'zh_tw', '美國'],
            'Taiwan, own name' => ['+886912345678', 'zh_TW', '台灣'],
            'Hong Kong' => ['+971501234567', 'zh_HK', '阿拉伯聯合酋長國'],
            'Macau' => ['+971501234567', 'zh_MO', '阿拉伯聯合酋長國'],
            'Taiwan differs from Hong Kong' => ['+971501234567', 'zh_TW', '阿拉伯聯合大公國'],
            'Traditional Chinese' => ['+16502530000', 'zh_Hant', '美國'],
            'Traditional Chinese for Taiwan' => ['+16502530000', 'zh_Hant_TW', '美國'],
            'Simplified Chinese for Taiwan' => ['+16502530000', 'zh_Hans_TW', '美国'],
            'China' => ['+16502530000', 'zh_CN', '美国'],
            'Chinese' => ['+16502530000', 'zh', '美国'],
            'old code for Hebrew' => ['+16502530000', 'iw', 'ארצות הברית'],
            'old code for Hebrew, with region' => ['+16502530000', 'iw_IL', 'ארצות הברית'],
            'old code for Hebrew, upper case' => ['+16502530000', 'IW', 'ארצות הברית'],
            'Hebrew' => ['+16502530000', 'he', 'ארצות הברית'],
            'old code for Indonesian' => ['+16502530000', 'in', 'Amerika Serikat'],
            'old code for Yiddish' => ['+16502530000', 'ji', 'פֿאַראייניגטע שטאַטן'],
            'unknown language' => ['+16502530000', 'xx', 'United States'],
            'unknown language, with region' => ['+16502530000', 'xx_YY', 'United States'],
            'no language' => ['+16502530000', '', 'United States'],
            'German' => ['+16502530000', 'de', 'Vereinigte Staaten'],
        ];
    }

    #[DataProvider('countryNames')]
    public function testCountryName(string $number, string $locale, string $expected): void
    {
        PhoneNumberUtil::resetInstance();
        PhoneNumberOfflineGeocoder::resetInstance();

        // A user in another region is given the name of the country and nothing else
        self::assertSame(
            $expected,
            PhoneNumberOfflineGeocoder::getInstance()->getDescriptionForNumber(
                PhoneNumberUtil::getInstance()->parse($number),
                $locale,
                'ZZ'
            )
        );
    }

    public function testCountryNameWhenTheLanguageHasNoAreaNames(): void
    {
        PhoneNumberUtil::resetInstance();
        PhoneNumberOfflineGeocoder::resetInstance();
        $geocoder = PhoneNumberOfflineGeocoder::getInstance();

        // A mobile number has no area name, so the description is the name of the country
        $number = PhoneNumberUtil::getInstance()->parse('+886912345678');

        self::assertSame('台灣', $geocoder->getDescriptionForNumber($number, 'zh_TW'));
        self::assertSame('Taiwan', $geocoder->getDescriptionForNumber($number, 'xx'));
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\geocoding\PhoneNumberOfflineGeocoder;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * There is no Traditional Chinese geocoding data for China. As in Java, the Simplified Chinese name
 * of the city is used, not only the name of the country.
 */
class TraditionalChineseGeocodingTest extends TestCase
{
    /**
     * @return array<string, array{string, string, string}>
     */
    public static function numbers(): array
    {
        return [
            'China, Taiwan locale' => ['+861062345678', 'zh_TW', '北京市'],
            'China, Hong Kong locale' => ['+861062345678', 'zh_HK', '北京市'],
            'China, Macau locale' => ['+861062345678', 'zh_MO', '北京市'],
            'China, China locale' => ['+861062345678', 'zh_CN', '北京市'],
            'Taiwan has Traditional Chinese data' => ['+886223456789', 'zh_TW', '臺北'],
        ];
    }

    #[DataProvider('numbers')]
    public function testDescription(string $number, string $locale, string $expected): void
    {
        PhoneNumberUtil::resetInstance();
        PhoneNumberOfflineGeocoder::resetInstance();

        self::assertSame(
            $expected,
            PhoneNumberOfflineGeocoder::getInstance()->getDescriptionForNumber(
                PhoneNumberUtil::getInstance()->parse($number),
                $locale
            )
        );
    }
}

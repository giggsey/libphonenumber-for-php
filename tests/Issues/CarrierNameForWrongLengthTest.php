<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberToCarrierMapper;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Java has no carrier name for a +1 number of the wrong length.
 */
class CarrierNameForWrongLengthTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function numbers(): array
    {
        return [
            'ten digits' => ['+18765230123', 'Digicel'],
            'nine digits' => ['+1876523012', ''],
            'eleven digits' => ['+187652301234', ''],
        ];
    }

    #[DataProvider('numbers')]
    public function testCarrierName(string $number, string $expected): void
    {
        PhoneNumberUtil::resetInstance();

        self::assertSame(
            $expected,
            PhoneNumberToCarrierMapper::getInstance()->getNameForValidNumber(PhoneNumberUtil::getInstance()->parse($number), 'en')
        );
    }
}

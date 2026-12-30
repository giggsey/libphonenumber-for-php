<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function mb_str_split;

/**
 * Java takes one UTF-16 code unit at a time, so a digit from outside the Basic Multilingual Plane,
 * such as the mathematical digit "𝟞", is not a digit for AsYouTypeFormatter. It is shown as it was
 * typed and the formatting stops. It must not disappear from the number.
 */
class AsYouTypeDigitsOutsideBmpTest extends TestCase
{
    /**
     * @return array<string, array{string, string, list<string>}>
     */
    public static function numbers(): array
    {
        return [
            'in the middle' => [
                "650\u{1D7DE}2530000",
                'US',
                ['6', '65', '650', '650𝟞', '650𝟞2', '650𝟞25', '650𝟞253', '650𝟞2530', '650𝟞25300', '650𝟞253000', '650𝟞2530000'],
            ],
            'first character' => [
                "\u{1D7DE}502530000",
                'US',
                ['𝟞', '𝟞5', '𝟞50', '𝟞502', '𝟞5025', '𝟞50253', '𝟞502530', '𝟞5025300', '𝟞50253000', '𝟞502530000'],
            ],
            'after formatting has started' => [
                "+4420\u{1D7DF}0313000",
                'GB',
                ['+', '+4', '+44 ', '+44 2', '+44 20', '+4420𝟟', '+4420𝟟0', '+4420𝟟03', '+4420𝟟031', '+4420𝟟0313', '+4420𝟟03130', '+4420𝟟031300', '+4420𝟟0313000'],
            ],
            'Adlam digit' => [
                "6502530\u{1E950}00",
                'US',
                ['6', '65', '650', '650-2', '650-25', '650-253', '650-2530', '6502530𞥐', '6502530𞥐0', '6502530𞥐00'],
            ],
        ];
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('numbers')]
    public function testDigitIsShownAsTyped(string $number, string $region, array $expected): void
    {
        PhoneNumberUtil::resetInstance();
        $formatter = PhoneNumberUtil::getInstance()->getAsYouTypeFormatter($region);

        $shown = [];
        foreach (mb_str_split($number) as $character) {
            $shown[] = $formatter->inputDigit($character);
        }

        self::assertSame($expected, $shown);
    }

    public function testDigitsOfTheBasicMultilingualPlaneAreStillDigits(): void
    {
        PhoneNumberUtil::resetInstance();
        $formatter = PhoneNumberUtil::getInstance()->getAsYouTypeFormatter('US');

        $shown = '';
        // Full-width digits
        foreach (mb_str_split('６５０２５３００００') as $character) {
            $shown = $formatter->inputDigit($character);
        }

        self::assertSame('(650) 253-0000', $shown);
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function mb_str_split;

/**
 * A number typed with a full-width plus sign "＋" is shown as it was entered, like in Java. The plus
 * sign must not disappear, and the rest must not be formatted as a national number.
 */
class FullwidthPlusAsYouTypeTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function numbers(): array
    {
        return [
            'UK number typed in the US' => ['＋442070313000', 'US'],
            'US number typed in the US' => ['＋16502530000', 'US'],
            'number typed in Lesotho' => ['＋21312345678', 'LS'],
        ];
    }

    #[DataProvider('numbers')]
    public function testInputIsShownAsEntered(string $number, string $region): void
    {
        PhoneNumberUtil::resetInstance();
        $formatter = PhoneNumberUtil::getInstance()->getAsYouTypeFormatter($region);

        $entered = '';
        foreach (mb_str_split($number) as $character) {
            $entered .= $character;
            self::assertSame($entered, $formatter->inputDigit($character));
        }
    }

    public function testOtherCharactersNeverComeOutAsNul(): void
    {
        PhoneNumberUtil::resetInstance();
        $formatter = PhoneNumberUtil::getInstance()->getAsYouTypeFormatter('US');

        // A mathematical digit six, and a full-width plus sign that is not the first character
        foreach (mb_str_split("650\u{1D7DE}253\u{FF0B}0000") as $character) {
            self::assertStringNotContainsString("\0", $formatter->inputDigit($character));
        }
    }
}

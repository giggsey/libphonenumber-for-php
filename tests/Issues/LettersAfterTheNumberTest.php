<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * parse() must treat letters after the number the same in every script. "650 253 0000 abc" was
 * already rejected or read as a vanity number, but letters outside A-Z were dropped.
 */
class LettersAfterTheNumberTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function numbersWithLetters(): array
    {
        return [
            'accented letter' => ['650 253 0000é'],
            'Cyrillic word' => ['650 253 0000 доб'],
            'Chinese word' => ['650 253 0000 分机'],
            'superscript two' => ['650 253 0000²'],
        ];
    }

    #[DataProvider('numbersWithLetters')]
    public function testLettersAreNotDropped(string $number): void
    {
        PhoneNumberUtil::resetInstance();

        $this->expectException(NumberParseException::class);
        PhoneNumberUtil::getInstance()->parse($number, 'US');
    }

    public function testTurkishIIsReadAsI(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();

        self::assertSame('6502530000', $phoneUtil->parse("650 253 0000 \u{0131}", 'US')->getNationalNumber());
        self::assertSame('5', $phoneUtil->parse("650 253 0000 \u{0130}NT 5", 'US')->getExtension());
    }

    public function testPunctuationIsStillDropped(): void
    {
        PhoneNumberUtil::resetInstance();

        self::assertSame('6502530000', PhoneNumberUtil::getInstance()->parse('650 253 0000 。', 'US')->getNationalNumber());
    }
}

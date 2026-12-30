<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\Matcher;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * In a regular expression "$" also matches before a line break at the end of the text. Java matches
 * the whole text, so a line break at the end is one more character that has to match.
 */
class LineBreakAtTheEndTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function digits(): array
    {
        return [
            'ASCII digits' => ["650 253 0000\n", '6502530000'],
            'one digit' => ["1\n", '1'],
            'full-width digit at the end' => ["650 253 000\u{FF10}\n", '6502530000'],
            'full-width digits' => ["\u{FF11}\u{FF12}\u{FF13}\n", '123'],
            'Windows line break' => ["650 253 0000\r\n", '6502530000'],
            'no line break' => ['650 253 0000', '6502530000'],
        ];
    }

    #[DataProvider('digits')]
    public function testNormalizeDigitsOnly(string $number, string $expected): void
    {
        self::assertSame($expected, PhoneNumberUtil::normalizeDigitsOnly($number));
        self::assertSame($expected, PhoneNumberUtil::normalize($number));
    }

    public function testNormalizeDigitsKeepsTheLineBreakWithTheOtherCharacters(): void
    {
        self::assertSame("650 253 0000\n", PhoneNumberUtil::normalizeDigits("650 253 000\u{FF10}\n", true));
    }

    public function testNumberWithLineBreakAtTheEndIsNotViable(): void
    {
        self::assertTrue(PhoneNumberUtil::isViablePhoneNumber('650 253 0000'));
        self::assertFalse(PhoneNumberUtil::isViablePhoneNumber("650 253 0000\n"));
        self::assertFalse(PhoneNumberUtil::isViablePhoneNumber("12\n"));

        self::assertTrue($this->phoneUtil->isAlphaNumber('1-800-FLOWERS'));
        self::assertFalse($this->phoneUtil->isAlphaNumber("1-800-FLOWERS\n"));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function numbersThatJavaRejects(): array
    {
        return [
            'before the ISDN subaddress' => ["+1 650 253 0000\n;isub=12"],
            'before the phone context' => ["tel:650-253-0000\n;phone-context=+1"],
            'before the subaddress of a toll-free number' => ["+80012345678\n;isub=1"],
        ];
    }

    #[DataProvider('numbersThatJavaRejects')]
    public function testParseRejectsLineBreakInsideTheNumber(string $number): void
    {
        self::assertFalse($this->phoneUtil->isPossibleNumber($number, 'US'));

        try {
            $this->phoneUtil->parse($number, 'US');
            self::fail('Expected a NumberParseException');
        } catch (NumberParseException $e) {
            self::assertSame(NumberParseException::NOT_A_NUMBER, $e->getErrorType());
        }
    }

    public function testParseStillAcceptsLineBreakAfterTheNumber(): void
    {
        foreach (["+1 650 253 0000\n", "650 253 0000 ext. 12\r\n", "tel:+16502530000;isub=1\n"] as $number) {
            self::assertSame(
                '+16502530000',
                $this->phoneUtil->format($this->phoneUtil->parse($number, 'US'), PhoneNumberFormat::E164)
            );
        }
    }

    public function testNationalNumberWithLineBreakIsNotValid(): void
    {
        $number = new PhoneNumber();
        $number->setCountryCode(49)->setNationalNumber('30123456');
        self::assertTrue($this->phoneUtil->isValidNumber($number));

        $number->setNationalNumber("30123456\n");
        self::assertFalse($this->phoneUtil->isValidNumber($number));
    }

    public function testMatcherMatchesTheWholeSubject(): void
    {
        self::assertTrue((new Matcher('\d+', '123'))->matches());
        self::assertFalse((new Matcher('\d+', "123\n"))->matches());
        self::assertTrue((new Matcher('\d+', "123\n"))->lookingAt());
    }
}

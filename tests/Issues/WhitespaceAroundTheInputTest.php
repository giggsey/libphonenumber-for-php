<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\TestCase;

use function str_repeat;

/**
 * White space around the input is part of it, like in Java: it is kept in the raw input, and it is not
 * valid after a phone context. It is still ignored around a number.
 */
class WhitespaceAroundTheInputTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    public function testRawInputKeepsWhitespace(): void
    {
        $number = $this->phoneUtil->parseAndKeepRawInput(' 650 253 0000  ', 'US');

        self::assertSame(' 650 253 0000  ', $number->getRawInput());
        self::assertSame('6502530000', $number->getNationalNumber());
    }

    public function testWhitespaceAfterThePhoneContext(): void
    {
        self::assertSame(44, $this->phoneUtil->parse('tel:2070313000;phone-context=+44')->getCountryCode());

        $this->expectException(NumberParseException::class);
        $this->expectExceptionCode(NumberParseException::NOT_A_NUMBER);
        $this->phoneUtil->parse('tel:2070313000;phone-context=+44 ');
    }

    public function testWhitespaceCountsTowardsTheMaximumLength(): void
    {
        $this->expectException(NumberParseException::class);
        $this->expectExceptionCode(NumberParseException::TOO_LONG);
        $this->phoneUtil->parse('650 253 0000' . str_repeat(' ', 250), 'US');
    }
}

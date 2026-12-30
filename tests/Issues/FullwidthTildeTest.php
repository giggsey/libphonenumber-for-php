<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\TestCase;

use function iterator_to_array;

/**
 * The full-width tilde "～" is valid punctuation in a phone number, like "~" and like in Java.
 */
class FullwidthTildeTest extends TestCase
{
    public function testFullwidthTilde(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();

        $number = $phoneUtil->parse('03～1234-5678', 'JP');
        self::assertSame('+81312345678', $phoneUtil->format($number, PhoneNumberFormat::E164));

        $matches = iterator_to_array($phoneUtil->findNumbers('電話 03～1234-5678 です', 'JP'), false);
        self::assertCount(1, $matches);
        self::assertSame('03～1234-5678', $matches[0]->rawString());
    }
}

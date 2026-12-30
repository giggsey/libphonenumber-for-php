<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberType;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\TestCase;

/**
 * EMERGENCY, SHORT_CODE and STANDARD_RATE do not exist in Java's PhoneNumberType, and no number that
 * PhoneNumberUtil knows has one of them.
 */
class SupportedTypesTest extends TestCase
{
    public function testShortNumberTypesAreLeftOut(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();

        foreach ([$phoneUtil->getSupportedTypesForRegion('GB'), $phoneUtil->getSupportedTypesForNonGeoEntity(979)] as $types) {
            self::assertContains(PhoneNumberType::PREMIUM_RATE, $types);
            self::assertNotContains(PhoneNumberType::EMERGENCY, $types);
            self::assertNotContains(PhoneNumberType::SHORT_CODE, $types);
            self::assertNotContains(PhoneNumberType::STANDARD_RATE, $types);
        }

        // VOICEMAIL comes after EMERGENCY in the list of types, and is not left out with it
        self::assertContains(PhoneNumberType::VOICEMAIL, $phoneUtil->getSupportedTypesForRegion('IT'));
    }
}

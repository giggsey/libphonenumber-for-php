<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * Compares the shortcuts for every region. This takes long when code coverage is collected, and the
 * mutation tests skip the code that a slow test covers. So it does not count as coverage, and
 * PhoneNumberUtilShortcutsTest does the same for a few regions.
 */
#[CoversNothing]
class PhoneNumberUtilShortcutsInEveryRegionTest extends PhoneNumberUtilShortcutsTestCase
{
    /**
     * @return array<string,array{string}>
     */
    public static function regions(): array
    {
        PhoneNumberUtil::resetInstance();
        $regions = [];
        foreach (PhoneNumberUtil::getInstance()->getSupportedRegions() as $regionCode) {
            $regions[$regionCode] = [$regionCode];
        }
        // The non-geographical entities.
        $regions[PhoneNumberUtil::REGION_CODE_FOR_NON_GEO_ENTITY] = [PhoneNumberUtil::REGION_CODE_FOR_NON_GEO_ENTITY];

        return $regions;
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\PhoneNumberUtil;

/**
 * PhoneNumberUtil only takes its shortcuts when it is not subclassed, because they skip methods
 * that a subclass can override. So this subclass gets every result the long way, with the same
 * steps as the Java version.
 *
 * @internal
 */
class PhoneNumberUtilWithoutShortcuts extends PhoneNumberUtil
{
    protected static ?PhoneNumberUtil $instance = null;
}

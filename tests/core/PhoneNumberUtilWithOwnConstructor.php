<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\MetadataSourceInterface;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\RegexBasedMatcher;

/**
 * A subclass with a public constructor of its own. It either calls the constructor of
 * PhoneNumberUtil, or sets up by itself what that one sets up for a subclass.
 *
 * @internal
 */
class PhoneNumberUtilWithOwnConstructor extends PhoneNumberUtil
{
    /**
     * @param array<int,string[]> $countryCallingCodeToRegionCodeMap
     */
    public function __construct(MetadataSourceInterface $metadataSource, array $countryCallingCodeToRegionCodeMap, bool $callParent = true)
    {
        if ($callParent) {
            parent::__construct($metadataSource, $countryCallingCodeToRegionCodeMap);

            return;
        }

        $this->metadataSource = $metadataSource;
        $this->countryCallingCodeToRegionCodeMap = $countryCallingCodeToRegionCodeMap;
        $this->init();
        $this->matcherAPI = new RegexBasedMatcher();
    }
}

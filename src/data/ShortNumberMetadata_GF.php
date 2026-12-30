<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class ShortNumberMetadata_GF extends PhoneMetadata
{
    protected const ID = 'GF';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[13]\d(?:\d\d(?:\d{2})?)?', null, [2, 4, 6], []];
    protected const PREMIUM_RATE = ['3[2469]\d\d', '3200', [4], []];
    protected const TOLL_FREE = ['1[578]|3(?:0\d|1[0-689])\d', '15', [2, 4], []];
    protected const EMERGENCY = ['1[578]', '15', [2], []];
    protected const SHORT_CODE = ['1[578]|300[0-79]|(?:118[02-9]\d|3(?:0[1-9]|1[0-689]|[2469]\d))\d', '15', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

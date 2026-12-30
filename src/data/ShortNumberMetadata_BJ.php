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
class ShortNumberMetadata_BJ extends PhoneMetadata
{
    protected const ID = 'BJ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[17]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[246-8]|3[68]|6[06])|7[3-5]\d\d', '112', [], []];
    protected const EMERGENCY = ['11[246-8]', '112', [3], []];
    protected const SHORT_CODE = ['1(?:05|1[24-8]|2[02-5]|3[126-8]|5[05]|6[06]|89)|7[0-5]\d\d', '105', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['12[02-5]', '120', [3], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

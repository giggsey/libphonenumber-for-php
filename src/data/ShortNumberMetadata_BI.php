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
class ShortNumberMetadata_BI extends PhoneMetadata
{
    protected const ID = 'BI';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[16-9]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[237]|611', '112', [3], []];
    protected const EMERGENCY = ['11[237]', '112', [3], []];
    protected const SHORT_CODE = ['1(?:1\d|5[2-9]|6[0-256])|611|7(?:10|77|979)|8[28]8|900', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['611|7(?:10|77)|888|900', '611', [3], []];
    protected const SMS_SERVICES = ['(?:71|90)0', '710', [3], []];

    protected ?string $internationalPrefix = '';
}

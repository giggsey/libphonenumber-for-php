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
class ShortNumberMetadata_NC extends PhoneMetadata
{
    protected const ID = 'NC';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[135]\d{1,3}', null, [2, 3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0(?:00|1[23]|3[0-2]|8\d)|[5-8])|363\d|577', '15', [], []];
    protected const EMERGENCY = ['1[5-8]', '15', [2], []];
    protected const SHORT_CODE = ['1(?:0(?:0[06]|1[02-46]|20|3[0-25]|42|5[058]|77|88)|[5-8])|3631|5[6-8]\d', '15', [], []];
    protected const STANDARD_RATE = ['5(?:67|88)', '567', [3], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

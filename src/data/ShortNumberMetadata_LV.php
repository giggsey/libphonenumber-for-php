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
class ShortNumberMetadata_LV extends PhoneMetadata
{
    protected const ID = 'LV';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[018]\d{1,5}', null, [2, 3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['1180|821\d\d', '1180', [4, 5], []];
    protected const TOLL_FREE = ['0[1-3]|11(?:[023]|6\d{3})', '01', [2, 3, 6], []];
    protected const EMERGENCY = ['0[1-3]|11[023]', '01', [2, 3], []];
    protected const SHORT_CODE = ['0[1-4]|1(?:1(?:[02-4]|6(?:000|111)|8[0189])|(?:5|65)5|77)|821[57]4', '01', [], []];
    protected const STANDARD_RATE = ['1181', '1181', [4], []];
    protected const CARRIER_SPECIFIC = ['165\d', '1650', [4], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

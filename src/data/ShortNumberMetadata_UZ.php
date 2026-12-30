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
class ShortNumberMetadata_UZ extends PhoneMetadata
{
    protected const ID = 'UZ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[04]\d(?:\d(?:\d{2})?)?', null, [2, 3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['0(?:0[1-3]|[1-3]|50)', '01', [2, 3], []];
    protected const EMERGENCY = ['0(?:0[1-3]|[1-3]|50)', '01', [2, 3], []];
    protected const SHORT_CODE = ['0(?:0[1-3]|[1-3]|50)|45400', '01', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['454\d\d', '45400', [5], []];
    protected const SMS_SERVICES = ['454\d\d', '45400', [5], []];

    protected ?string $internationalPrefix = '';
}

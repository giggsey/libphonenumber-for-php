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
class ShortNumberMetadata_TM extends PhoneMetadata
{
    protected const ID = 'TM';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['0\d', null, [2], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['0[1-49]', '01', [], []];
    protected const EMERGENCY = ['0[1-3]', '01', [], []];
    protected const SHORT_CODE = ['0[1-49]', '01', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

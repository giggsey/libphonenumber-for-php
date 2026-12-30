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
class ShortNumberMetadata_BB extends PhoneMetadata
{
    protected const ID = 'BB';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[2-689]\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['988|[2359]11', '211', [], []];
    protected const EMERGENCY = ['[2359]11', '211', [], []];
    protected const SHORT_CODE = ['988|[2-689]11', '211', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['[468]11', '411', [], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

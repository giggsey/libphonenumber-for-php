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
class ShortNumberMetadata_AG extends PhoneMetadata
{
    protected const ID = 'AG';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['9(?:11|88|99)', '911', [], []];
    protected const EMERGENCY = ['9(?:11|99)', '911', [], []];
    protected const SHORT_CODE = ['176|9(?:11|88|99)', '176', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['176', '176', [], []];
    protected const SMS_SERVICES = ['176', '176', [], []];

    protected ?string $internationalPrefix = '';
}

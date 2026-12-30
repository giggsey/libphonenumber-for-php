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
class ShortNumberMetadata_JM extends PhoneMetadata
{
    protected const ID = 'JM';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[029]|9(?:11|88)', '110', [], []];
    protected const EMERGENCY = ['11[029]|911', '110', [], []];
    protected const SHORT_CODE = ['1(?:1[029]|76)|9(?:11|88)', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['176', '176', [], []];
    protected const SMS_SERVICES = ['176', '176', [], []];

    protected ?string $internationalPrefix = '';
}

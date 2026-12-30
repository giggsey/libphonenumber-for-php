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
class ShortNumberMetadata_BZ extends PhoneMetadata
{
    protected const ID = 'BZ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['9\d\d?', null, [2, 3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['9(?:0|11|22|66|77|9[09])', '90', [], []];
    protected const EMERGENCY = ['9(?:0|11|90)', '90', [], []];
    protected const SHORT_CODE = ['9(?:0|11|22|66|77|9[09])', '90', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

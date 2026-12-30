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
class ShortNumberMetadata_NI extends PhoneMetadata
{
    protected const ID = 'NI';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[12467]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[58]|2[08])|737\d', '115', [], []];
    protected const EMERGENCY = ['1(?:1[58]|2[08])', '115', [3], []];
    protected const SHORT_CODE = ['1(?:1[58]|200)|4878|7(?:010|373)|12[0158]|(?:19|[267]1)00', '115', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

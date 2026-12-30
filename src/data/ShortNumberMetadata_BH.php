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
class ShortNumberMetadata_BH extends PhoneMetadata
{
    protected const ID = 'BH';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[0189]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = ['9[148]\d{3}', '91000', [5], []];
    protected const TOLL_FREE = ['(?:0[167]|81)\d{3}|[19]99', '199', [], []];
    protected const EMERGENCY = ['[19]99', '199', [3], []];

    protected const SHORT_CODE = [
        '1(?:[02]\d|12|4[01]|51|8[18]|9[169])|99[02489]|(?:0[167]|8[158]|9[148])\d{3}',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['0[67]\d{3}|88000|98555', '06000', [5], []];
    protected const SMS_SERVICES = ['88000|98555', '88000', [5], []];

    protected ?string $internationalPrefix = '';
}

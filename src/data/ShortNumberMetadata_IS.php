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
class ShortNumberMetadata_IS extends PhoneMetadata
{
    protected const ID = 'IS';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d\d(?:\d(?:\d{2})?)?', null, [3, 4, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:12|71\d)', '112', [3, 4], []];
    protected const EMERGENCY = ['112', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:1(?:[28]|61(?:16|23))|4(?:00|1[145]|4[0146])|55|7(?:00|17|7[07-9])|8(?:[02]0|1[16-9]|88)|900)',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['14(?:0\d|41)', '1400', [4], []];
    protected const SMS_SERVICES = ['1(?:415|90\d)', '1415', [4], []];

    protected ?string $internationalPrefix = '';
}

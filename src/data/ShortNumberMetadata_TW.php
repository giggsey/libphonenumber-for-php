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
class ShortNumberMetadata_TW extends PhoneMetadata
{
    protected const ID = 'TW';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = ['10[56]', '105', [3], []];
    protected const TOLL_FREE = ['1(?:1[0289]|81\d|9(?:1[01]|2\d))', '110', [], []];
    protected const EMERGENCY = ['11[029]', '110', [3], []];

    protected const SHORT_CODE = [
        '1(?:0[04-6]|1[0237-9]|3[389]|6[05-8]|7[07]|8(?:0|11)|9(?:1[019]|2[25]|5[057]|68|8[05]|9[15689]))',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['1(?:65|9(?:19|50|85|98))', '165', [], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

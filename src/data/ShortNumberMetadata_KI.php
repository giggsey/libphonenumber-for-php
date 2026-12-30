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
class ShortNumberMetadata_KI extends PhoneMetadata
{
    protected const ID = 'KI';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[179]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['19[2-5]|99[2-4]', '192', [3], []];
    protected const EMERGENCY = ['19[2-5]|99[2-4]', '192', [3], []];
    protected const SHORT_CODE = ['1(?:05[0-259]|88|9[2-5])|777|99[2-4]|10[0-8]', '100', [], []];
    protected const STANDARD_RATE = ['103', '103', [3], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}

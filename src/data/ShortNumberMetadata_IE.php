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
class ShortNumberMetadata_IE extends PhoneMetadata
{
    protected const ID = 'IE';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[159]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['5[37]\d{3}', '53000', [5], []];
    protected const TOLL_FREE = ['11(?:2|6\d{3})|999', '112', [3, 6], []];
    protected const EMERGENCY = ['112|999', '112', [3], []];
    protected const SHORT_CODE = ['11(?:2|6(?:00[06]|1(?:1[17]|23)))|999|(?:1(?:18|9)|5[0137]\d)\d\d', '112', [], []];
    protected const STANDARD_RATE = ['51\d{3}', '51000', [5], []];
    protected const CARRIER_SPECIFIC = ['51210', '51210', [5], []];
    protected const SMS_SERVICES = ['51210|(?:118|5[037]\d)\d\d', '11800', [5], []];

    protected ?string $internationalPrefix = '';
}

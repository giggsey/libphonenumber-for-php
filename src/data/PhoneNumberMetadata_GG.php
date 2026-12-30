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
class PhoneNumberMetadata_GG extends PhoneMetadata
{
    protected const ID = 'GG';
    protected const COUNTRY_CODE = 44;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:1481|[357-9]\d{3})\d{6}|8\d{6}(?:\d{2})?', null, [7, 9, 10], [6]];
    protected const MOBILE = ['7(?:(?:781|839)\d|911[17])\d{5}', '7781123456', [10], []];
    protected const PREMIUM_RATE = ['(?:8(?:4[2-5]|7[0-3])|9(?:[01]\d|8[0-3]))\d{7}|845464\d', '9012345678', [7, 10], []];
    protected const FIXED_LINE = ['1481[25-9]\d{5}', '1481256789', [10], [6]];
    protected const TOLL_FREE = ['80[08]\d{7}|800\d{6}|8001111', '8001234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = ['70\d{8}', '7012345678', [10], []];
    protected const VOIP = ['56\d{8}', '5612345678', [10], []];

    protected const PAGER = [
        '76(?:464|652)\d{5}|76(?:0[0-28]|2[356]|34|4[01347]|5[49]|6[0-369]|77|8[14]|9[139])\d{6}',
        '7640123456',
        [10],
        [],
    ];

    protected const UAN = ['(?:3[0347]|55)\d{8}', '5512345678', [10], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:1481|[357-9]\d{3})\d{6}|8\d{6}(?:\d{2})?)$)(?:(?:(?:8(?:4[2-5]|7[0-3])|9(?:[01]\d|8[0-3]))\d{7}|845464\d)$(*MARK:4)|(?:80[08]\d{7}|800\d{6}|8001111)$(*MARK:3))/',
        9 => '/^(?=(?:(?:1481|[357-9]\d{3})\d{6}|8\d{6}(?:\d{2})?)$)(?:(?:80[08]\d{7}|800\d{6}|8001111)$(*MARK:3))/',
        10 => '/^(?=(?:(?:1481|[357-9]\d{3})\d{6}|8\d{6}(?:\d{2})?)$)(?:(?:(?:8(?:4[2-5]|7[0-3])|9(?:[01]\d|8[0-3]))\d{7}|845464\d)$(*MARK:4)|(?:80[08]\d{7}|800\d{6}|8001111)$(*MARK:3)|(?:56\d{8})$(*MARK:6)|(?:70\d{8})$(*MARK:7)|(?:76(?:464|652)\d{5}|76(?:0[0-28]|2[356]|34|4[01347]|5[49]|6[0-369]|77|8[14]|9[139])\d{6})$(*MARK:8)|(?:(?:3[0347]|55)\d{8})$(*MARK:9)|(?=(?:1481[25-9]\d{5})$)(?:7(?:(?:781|839)\d|911[17])\d{5})$(*MARK:2)|(?:1481[25-9]\d{5})$(*MARK:0)|(?:7(?:(?:781|839)\d|911[17])\d{5})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '([25-9]\d{5})$|0|180020';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '1481$1';
}

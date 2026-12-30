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
class PhoneNumberMetadata_JE extends PhoneMetadata
{
    protected const ID = 'JE';
    protected const COUNTRY_CODE = 44;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['1534\d{6}|(?:[3578]\d|90)\d{8}', null, [10], [6]];
    protected const MOBILE = ['7(?:(?:(?:50|82)9|937)\d|7(?:00[378]|97\d))\d{5}', '7797712345', [], []];

    protected const PREMIUM_RATE = [
        '(?:8(?:4(?:4(?:4(?:05|42|69)|703)|5(?:041|800))|7(?:0002|1206))|90(?:066[59]|1810|71(?:07|55)))\d{4}',
        '9018105678',
        [],
        [],
    ];

    protected const FIXED_LINE = ['1534[0-24-8]\d{5}', '1534456789', [], [6]];
    protected const TOLL_FREE = ['80(?:07(?:35|81)|8901)\d{4}', '8007354567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = ['701511\d{4}', '7015115678', [], []];
    protected const VOIP = ['56\d{8}', '5612345678', [], []];

    protected const PAGER = [
        '76(?:464|652)\d{5}|76(?:0[0-28]|2[356]|34|4[01347]|5[49]|6[0-369]|77|8[14]|9[139])\d{6}',
        '7640123456',
        [],
        [],
    ];

    protected const UAN = [
        '(?:3(?:0(?:07(?:35|81)|8901)|3\d{4}|4(?:4(?:4(?:05|42|69)|703)|5(?:041|800))|7(?:0002|1206))|55\d{4})\d{4}',
        '5512345678',
        [],
        [],
    ];

    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:1534\d{6}|(?:[3578]\d|90)\d{8})$)(?:(?:(?:8(?:4(?:4(?:4(?:05|42|69)|703)|5(?:041|800))|7(?:0002|1206))|90(?:066[59]|1810|71(?:07|55)))\d{4})$(*MARK:4)|(?:80(?:07(?:35|81)|8901)\d{4})$(*MARK:3)|(?:56\d{8})$(*MARK:6)|(?:701511\d{4})$(*MARK:7)|(?:76(?:464|652)\d{5}|76(?:0[0-28]|2[356]|34|4[01347]|5[49]|6[0-369]|77|8[14]|9[139])\d{6})$(*MARK:8)|(?:(?:3(?:0(?:07(?:35|81)|8901)|3\d{4}|4(?:4(?:4(?:05|42|69)|703)|5(?:041|800))|7(?:0002|1206))|55\d{4})\d{4})$(*MARK:9)|(?=(?:1534[0-24-8]\d{5})$)(?:7(?:(?:(?:50|82)9|937)\d|7(?:00[378]|97\d))\d{5})$(*MARK:2)|(?:1534[0-24-8]\d{5})$(*MARK:0)|(?:7(?:(?:(?:50|82)9|937)\d|7(?:00[378]|97\d))\d{5})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '([0-24-8]\d{5})$|0|180020';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '1534$1';
}

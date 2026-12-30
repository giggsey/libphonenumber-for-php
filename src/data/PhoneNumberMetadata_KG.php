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
class PhoneNumberMetadata_KG extends PhoneMetadata
{
    protected const ID = 'KG';
    protected const COUNTRY_CODE = 996;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['8\d{9}|[235-9]\d{8}', null, [9, 10], [5, 6]];

    protected const MOBILE = [
        '312(?:58\d|973)\d{3}|(?:2(?:0[0-35]|2\d)|5[0-24-7]\d|600|7(?:[07]\d|55)|88[08]|9(?:12|9[05-9]))\d{6}',
        '700123456',
        [9],
        [],
    ];

    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '312(?:5[0-79]\d|9(?:[0-689]\d|7[0-24-9]))\d{3}|(?:3(?:1(?:2[0-46-8]|3[1-9]|47|[56]\d)|2(?:22|3[0-479]|6[0-7])|4(?:22|5[6-9]|6\d)|5(?:22|3[4-7]|59|6\d)|6(?:22|5[35-7]|6\d)|7(?:22|3[468]|4[1-9]|59|[67]\d)|9(?:22|4[1-8]|6\d))|6(?:09|12|2[2-4])\d)\d{5}',
        '312123456',
        [9],
        [5, 6],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{5})', '$1 $2', ['3(?:1[346]|[24-79])'], '0$1', null, false, '0$1 $2'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[235-79]|88'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d)(\d{2,3})', '$1 $2 $3 $4', ['8'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['800\d{6,7}', '800123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:8\d{9}|[235-9]\d{8})$)(?:(?:800\d{6,7})$(*MARK:3)|(?=(?:312(?:5[0-79]\d|9(?:[0-689]\d|7[0-24-9]))\d{3}|(?:3(?:1(?:2[0-46-8]|3[1-9]|47|[56]\d)|2(?:22|3[0-479]|6[0-7])|4(?:22|5[6-9]|6\d)|5(?:22|3[4-7]|59|6\d)|6(?:22|5[35-7]|6\d)|7(?:22|3[468]|4[1-9]|59|[67]\d)|9(?:22|4[1-8]|6\d))|6(?:09|12|2[2-4])\d)\d{5})$)(?:312(?:58\d|973)\d{3}|(?:2(?:0[0-35]|2\d)|5[0-24-7]\d|600|7(?:[07]\d|55)|88[08]|9(?:12|9[05-9]))\d{6})$(*MARK:2)|(?:312(?:5[0-79]\d|9(?:[0-689]\d|7[0-24-9]))\d{3}|(?:3(?:1(?:2[0-46-8]|3[1-9]|47|[56]\d)|2(?:22|3[0-479]|6[0-7])|4(?:22|5[6-9]|6\d)|5(?:22|3[4-7]|59|6\d)|6(?:22|5[35-7]|6\d)|7(?:22|3[468]|4[1-9]|59|[67]\d)|9(?:22|4[1-8]|6\d))|6(?:09|12|2[2-4])\d)\d{5})$(*MARK:0)|(?:312(?:58\d|973)\d{3}|(?:2(?:0[0-35]|2\d)|5[0-24-7]\d|600|7(?:[07]\d|55)|88[08]|9(?:12|9[05-9]))\d{6})$(*MARK:1))/',
        '/^(?=(?:8\d{9}|[235-9]\d{8})$)(?:(?:800\d{6,7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:3(?:1[346]|[24-79])))(?:(\d{4})(\d{5}))$(*MARK:0)|(?=(?:[235-79]|88))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:8))(?:(\d{3})(\d{3})(\d)(\d{2,3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}

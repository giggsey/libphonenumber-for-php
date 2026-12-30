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
class PhoneNumberMetadata_BO extends PhoneMetadata
{
    protected const ID = 'BO';
    protected const COUNTRY_CODE = 591;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[2-7]\d\d|8001)\d{5}', null, [8, 9], [7]];
    protected const MOBILE = ['(?:57|[67]\d)\d{6}', '71234567', [8], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:2(?:2\d\d|5(?:11|[258]\d|9[67])|6(?:12|2\d|9[34])|8(?:2[34]|39|62))|3(?:3\d\d|4(?:6\d|8[24])|8(?:25|42|5[257]|86|9[25])|9(?:[27]\d|3[2-4]|4[248]|5[24]|6[2-6]))|4(?:4\d\d|6(?:11|[24689]\d|72)))\d{4}',
        '22123456',
        [8],
        [7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{7})', '$1 $2', ['[23]|4[46]|50'], null, '0$CC $1', false],
        ['(\d{8})', '$1', ['[5-7]'], null, '0$CC $1', false],
        ['(\d{3})(\d{2})(\d{4})', '$1 $2 $3', ['8'], null, '0$CC $1', false],
    ];

    protected const TOLL_FREE = ['8001[07]\d{4}', '800171234', [9], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['50\d{6}', '50123456', [8], [7]];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['8001[07]\d{4}', null, [9], []];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[2-7]\d\d|8001)\d{5})$)(?:(?:50\d{6})$(*MARK:6)|(?=(?:(?:2(?:2\d\d|5(?:11|[258]\d|9[67])|6(?:12|2\d|9[34])|8(?:2[34]|39|62))|3(?:3\d\d|4(?:6\d|8[24])|8(?:25|42|5[257]|86|9[25])|9(?:[27]\d|3[2-4]|4[248]|5[24]|6[2-6]))|4(?:4\d\d|6(?:11|[24689]\d|72)))\d{4})$)(?:(?:57|[67]\d)\d{6})$(*MARK:2)|(?:(?:2(?:2\d\d|5(?:11|[258]\d|9[67])|6(?:12|2\d|9[34])|8(?:2[34]|39|62))|3(?:3\d\d|4(?:6\d|8[24])|8(?:25|42|5[257]|86|9[25])|9(?:[27]\d|3[2-4]|4[248]|5[24]|6[2-6]))|4(?:4\d\d|6(?:11|[24689]\d|72)))\d{4})$(*MARK:0)|(?:(?:57|[67]\d)\d{6})$(*MARK:1))/',
        '/^(?=(?:(?:[2-7]\d\d|8001)\d{5})$)(?:(?:8001[07]\d{4})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[23]|4[46]|50))(?:(\d)(\d{7}))$(*MARK:0)|(?=(?:[5-7]))(?:(\d{8}))$(*MARK:1)|(?=(?:8))(?:(\d{3})(\d{2})(\d{4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0(1\d)?';
    protected ?string $internationalPrefix = '00(?:1\d)?';
}

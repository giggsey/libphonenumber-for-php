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
class PhoneNumberMetadata_PT extends PhoneMetadata
{
    protected const ID = 'PT';
    protected const COUNTRY_CODE = 351;
    protected const GENERAL_DESC = ['1693\d{5}|(?:[26-9]\d|30)\d{7}', null, [9], []];

    protected const MOBILE = [
        '6(?:[06]92(?:30|9\d)|[35]92(?:[049]\d|3[034]))\d{3}|(?:(?:16|6[0356])93|9(?:[1-36]\d\d|480))\d{5}',
        '912345678',
        [],
        [],
    ];

    protected const PREMIUM_RATE = ['(?:6(?:0[178]|4[68])\d|76(?:0[1-57]|1[2-47]|2[1-37]))\d{5}', '760123456', [], []];

    protected const FIXED_LINE = [
        '2(?:[12]\d|3[1-689]|4[1-59]|[57][1-9]|6[1-35689]|8[1-69]|9[1256])\d{6}',
        '212345678',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['2[12]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['16|[236-9]'], null, null, false],
    ];

    protected const TOLL_FREE = ['80[02]\d{6}', '800123456', [], []];
    protected const SHARED_COST = ['80(?:8\d|9[1579])\d{5}', '808123456', [], []];
    protected const PERSONAL_NUMBER = ['884[0-4689]\d{5}', '884123456', [], []];
    protected const VOIP = ['30\d{7}', '301234567', [], []];
    protected const PAGER = ['6(?:222\d|89(?:00|88|99))\d{4}', '622212345', [], []];
    protected const UAN = ['70(?:38[01]|596|(?:7\d|8[17])\d)\d{4}', '707123456', [], []];
    protected const VOICEMAIL = ['600\d{6}|6[06]92(?:0\d|3[349]|49)\d{3}', '600110000', [], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:1693\d{5}|(?:[26-9]\d|30)\d{7})$)(?:(?:(?:6(?:0[178]|4[68])\d|76(?:0[1-57]|1[2-47]|2[1-37]))\d{5})$(*MARK:4)|(?:80[02]\d{6})$(*MARK:3)|(?:80(?:8\d|9[1579])\d{5})$(*MARK:5)|(?:30\d{7})$(*MARK:6)|(?:884[0-4689]\d{5})$(*MARK:7)|(?:6(?:222\d|89(?:00|88|99))\d{4})$(*MARK:8)|(?:70(?:38[01]|596|(?:7\d|8[17])\d)\d{4})$(*MARK:9)|(?:600\d{6}|6[06]92(?:0\d|3[349]|49)\d{3})$(*MARK:28)|(?=(?:2(?:[12]\d|3[1-689]|4[1-59]|[57][1-9]|6[1-35689]|8[1-69]|9[1256])\d{6})$)(?:6(?:[06]92(?:30|9\d)|[35]92(?:[049]\d|3[034]))\d{3}|(?:(?:16|6[0356])93|9(?:[1-36]\d\d|480))\d{5})$(*MARK:2)|(?:2(?:[12]\d|3[1-689]|4[1-59]|[57][1-9]|6[1-35689]|8[1-69]|9[1256])\d{6})$(*MARK:0)|(?:6(?:[06]92(?:30|9\d)|[35]92(?:[049]\d|3[034]))\d{3}|(?:(?:16|6[0356])93|9(?:[1-36]\d\d|480))\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:2[12]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:0)|(?=(?:16|[236-9]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}

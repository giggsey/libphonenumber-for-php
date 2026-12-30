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
class PhoneNumberMetadata_LT extends PhoneMetadata
{
    protected const ID = 'LT';
    protected const COUNTRY_CODE = 370;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[3469]\d|52|[78]0)\d{6}', null, [8], []];
    protected const MOBILE = ['6\d{7}', '61234567', [], []];
    protected const PREMIUM_RATE = ['9(?:0[0239]|10)\d{5}', '90012345', [], []];
    protected const FIXED_LINE = ['(?:3[1478]|4[124-6]|52)\d{6}', '31234567', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['52[0-7]'], '(0-$1)', null, true, '(0-$1) $2 $3'],
        ['(\d{3})(\d{2})(\d{3})', '$1 $2 $3', ['[7-9]'], '0 $1', null, true, '0 $1 $2 $3'],
        ['(\d{2})(\d{6})', '$1 $2', ['37|4(?:[15]|6[1-8])'], '(0-$1)', null, true, '(0-$1) $2'],
        ['(\d{3})(\d{5})', '$1 $2', ['[3-6]'], '(0-$1)', null, true, '(0-$1) $2'],
    ];

    protected const TOLL_FREE = ['80[02]\d{5}', '80012345', [], []];
    protected const SHARED_COST = ['808\d{5}', '80812345', [], []];
    protected const PERSONAL_NUMBER = ['70[05]\d{5}', '70012345', [], []];
    protected const VOIP = ['[89]01\d{5}', '80123456', [], []];
    protected const PAGER = [];
    protected const UAN = ['70[67]\d{5}', '70712345', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[3469]\d|52|[78]0)\d{6})$)(?:(?:9(?:0[0239]|10)\d{5})$(*MARK:4)|(?:80[02]\d{5})$(*MARK:3)|(?:808\d{5})$(*MARK:5)|(?:[89]01\d{5})$(*MARK:6)|(?:70[05]\d{5})$(*MARK:7)|(?:70[67]\d{5})$(*MARK:9)|(?=(?:(?:3[1478]|4[124-6]|52)\d{6})$)(?:6\d{7})$(*MARK:2)|(?:(?:3[1478]|4[124-6]|52)\d{6})$(*MARK:0)|(?:6\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:52[0-7]))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[7-9]))(?:(\d{3})(\d{2})(\d{3}))$(*MARK:1)|(?=(?:37|4(?:[15]|6[1-8])))(?:(\d{2})(\d{6}))$(*MARK:2)|(?=(?:[3-6]))(?:(\d{3})(\d{5}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '[08]';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}

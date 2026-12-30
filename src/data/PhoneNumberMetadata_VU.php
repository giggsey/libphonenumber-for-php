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
class PhoneNumberMetadata_VU extends PhoneMetadata
{
    protected const ID = 'VU';
    protected const COUNTRY_CODE = 678;
    protected const GENERAL_DESC = ['[57-9]\d{6}|(?:[238]\d|48)\d{3}', null, [5, 7], []];
    protected const MOBILE = ['(?:[58]\d|7[0-7])\d{5}', '5912345', [7], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:38[0-8]|48[4-9])\d\d|(?:2[02-9]|3[4-7]|88)\d{3}', '22123', [5], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['[57-9]'], null, null, false]];
    protected const TOLL_FREE = ['81[18]\d\d', '81123', [5], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9(?:0[1-9]|1[01])\d{4}', '9010123', [7], []];
    protected const PAGER = [];
    protected const UAN = ['(?:3[03]|900\d)\d{3}', '30123', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:[57-9]\d{6}|(?:[238]\d|48)\d{3})$)(?:(?:81[18]\d\d)$(*MARK:3)|(?:(?:3[03]|900\d)\d{3})$(*MARK:9)|(?:(?:38[0-8]|48[4-9])\d\d|(?:2[02-9]|3[4-7]|88)\d{3})$(*MARK:0))/',
        7 => '/^(?=(?:[57-9]\d{6}|(?:[238]\d|48)\d{3})$)(?:(?:9(?:0[1-9]|1[01])\d{4})$(*MARK:6)|(?:(?:3[03]|900\d)\d{3})$(*MARK:9)|(?:(?:[58]\d|7[0-7])\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[57-9]))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

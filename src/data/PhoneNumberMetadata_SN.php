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
class PhoneNumberMetadata_SN extends PhoneMetadata
{
    protected const ID = 'SN';
    protected const COUNTRY_CODE = 221;
    protected const GENERAL_DESC = ['(?:[378]\d|93)\d{7}', null, [9], []];
    protected const MOBILE = ['7(?:[015-9]\d|21)\d{6}', '701234567', [], []];
    protected const PREMIUM_RATE = ['88[4689]\d{6}', '884123456', [], []];
    protected const FIXED_LINE = ['3(?:[026]\d|3[89])\d{6}', '301012345', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['8'], null, null, false],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[379]'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [], []];
    protected const SHARED_COST = ['81[02468]\d{6}', '810123456', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:39|93)\d{7}', '933301234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:(?:[378]\d|93)\d{7})$)(?:(?:88[4689]\d{6})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?:81[02468]\d{6})$(*MARK:5)|(?:(?:39|93)\d{7})$(*MARK:6)|(?=(?:3(?:[026]\d|3[89])\d{6})$)(?:7(?:[015-9]\d|21)\d{6})$(*MARK:2)|(?:3(?:[026]\d|3[89])\d{6})$(*MARK:0)|(?:7(?:[015-9]\d|21)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:8))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:[379]))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}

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
class PhoneNumberMetadata_HT extends PhoneMetadata
{
    protected const ID = 'HT';
    protected const COUNTRY_CODE = 509;
    protected const GENERAL_DESC = ['[2-589]\d{7}', null, [8], []];
    protected const MOBILE = ['(?:[34]\d|5[568])\d{6}', '34101234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2(?:2\d|5[1-5]|81|9[149])\d{5}', '22453300', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{4})', '$1 $2 $3', ['[2-589]'], null, null, false]];
    protected const TOLL_FREE = ['8\d{7}', '80012345', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9(?:[67][0-4]|8[0-3589]|9\d)\d{5}', '98901234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[2-589]\d{7})$)(?:(?:8\d{7})$(*MARK:3)|(?:9(?:[67][0-4]|8[0-3589]|9\d)\d{5})$(*MARK:6)|(?=(?:2(?:2\d|5[1-5]|81|9[149])\d{5})$)(?:(?:[34]\d|5[568])\d{6})$(*MARK:2)|(?:2(?:2\d|5[1-5]|81|9[149])\d{5})$(*MARK:0)|(?:(?:[34]\d|5[568])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-589]))(?:(\d{2})(\d{2})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

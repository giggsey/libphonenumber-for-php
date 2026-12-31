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
class PhoneNumberMetadata_MV extends PhoneMetadata
{
    protected const ID = 'MV';
    protected const COUNTRY_CODE = 960;
    protected const GENERAL_DESC = ['(?:800|9[0-57-9]\d)\d{7}|[34679]\d{6}', null, [7, 10], []];
    protected const MOBILE = ['(?:46[46]|[79]\d\d)\d{4}', '7712345', [7], []];
    protected const PREMIUM_RATE = ['900\d{7}', '9001234567', [10], []];
    protected const FIXED_LINE = ['(?:3(?:0[0-4]|3[0-59])|6(?:[58][024689]|6[024-68]|7[02468]))\d{4}', '6701234', [7], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1-$2', ['[34679]'], null, null, false],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['[89]'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{7}', '8001234567', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['4(?:0[01]|50)\d{4}', '4001234', [7], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:800|9[0-57-9]\d)\d{7}|[34679]\d{6})$)(?:(?:4(?:0[01]|50)\d{4})$(*MARK:9)|(?=(?:(?:3(?:0[0-4]|3[0-59])|6(?:[58][024689]|6[024-68]|7[02468]))\d{4})$)(?:(?:46[46]|[79]\d\d)\d{4})$(*MARK:2)|(?:(?:3(?:0[0-4]|3[0-59])|6(?:[58][024689]|6[024-68]|7[02468]))\d{4})$(*MARK:0)|(?:(?:46[46]|[79]\d\d)\d{4})$(*MARK:1))/',
        10 => '/^(?=(?:(?:800|9[0-57-9]\d)\d{7}|[34679]\d{6})$)(?:(?:900\d{7})$(*MARK:4)|(?:800\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[34679]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[89]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '0(?:0|19)';
    protected ?string $preferredInternationalPrefix = '00';
}

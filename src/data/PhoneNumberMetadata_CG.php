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
class PhoneNumberMetadata_CG extends PhoneMetadata
{
    protected const ID = 'CG';
    protected const COUNTRY_CODE = 242;
    protected const GENERAL_DESC = ['222\d{6}|(?:0\d|80)\d{7}', null, [9], []];
    protected const MOBILE = ['026(?:1[0-5]|6[6-9])\d{4}|0(?:[14-6]\d\d|2(?:40|5[5-8]|6[07-9]))\d{5}', '061234567', [], []];
    protected const PREMIUM_RATE = ['80[0-2]\d{6}', '800123456', [], []];
    protected const FIXED_LINE = ['222[1-589]\d{5}', '222123456', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{4})(\d{4})', '$1 $2 $3', ['8'], null, null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[02]'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:222\d{6}|(?:0\d|80)\d{7})$)(?:(?:80[0-2]\d{6})$(*MARK:4)|(?=(?:222[1-589]\d{5})$)(?:026(?:1[0-5]|6[6-9])\d{4}|0(?:[14-6]\d\d|2(?:40|5[5-8]|6[07-9]))\d{5})$(*MARK:2)|(?:222[1-589]\d{5})$(*MARK:0)|(?:026(?:1[0-5]|6[6-9])\d{4}|0(?:[14-6]\d\d|2(?:40|5[5-8]|6[07-9]))\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:8))(?:(\d)(\d{4})(\d{4}))$(*MARK:0)|(?=(?:[02]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}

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
class PhoneNumberMetadata_WF extends PhoneMetadata
{
    protected const ID = 'WF';
    protected const COUNTRY_CODE = 681;
    protected const GENERAL_DESC = ['(?:40|72|8\d{4})\d{4}|[89]\d{5}', null, [6, 9], []];
    protected const MOBILE = ['(?:72|8[23])\d{4}', '821234', [6], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['72\d{4}', '721234', [6], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})', '$1 $2 $3', ['[47-9]'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['80[0-5]\d{6}', '800012345', [9], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9[23]\d{4}', '921234', [6], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = ['[48]0\d{4}', '401234', [6], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:40|72|8\d{4})\d{4}|[89]\d{5})$)(?:(?:9[23]\d{4})$(*MARK:6)|(?:[48]0\d{4})$(*MARK:28)|(?=(?:72\d{4})$)(?:(?:72|8[23])\d{4})$(*MARK:2)|(?:72\d{4})$(*MARK:0)|(?:(?:72|8[23])\d{4})$(*MARK:1))/',
        9 => '/^(?=(?:(?:40|72|8\d{4})\d{4}|[89]\d{5})$)(?:(?:80[0-5]\d{6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[47-9]))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}

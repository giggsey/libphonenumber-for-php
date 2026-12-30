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
class PhoneNumberMetadata_TV extends PhoneMetadata
{
    protected const ID = 'TV';
    protected const COUNTRY_CODE = 688;
    protected const GENERAL_DESC = ['(?:2|7\d\d|90)\d{4}', null, [5, 6, 7], []];
    protected const MOBILE = ['(?:7[01]\d|90)\d{4}', '901234', [6, 7], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2[02-9]\d{3}', '20123', [5], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})', '$1 $2', ['2'], null, null, false],
        ['(\d{2})(\d{4})', '$1 $2', ['90'], null, null, false],
        ['(\d{2})(\d{5})', '$1 $2', ['7'], null, null, false],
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
        5 => '/^(?=(?:(?:2|7\d\d|90)\d{4})$)(?:(?:2[02-9]\d{3})$(*MARK:0))/',
        '/^(?=(?:(?:2|7\d\d|90)\d{4})$)(?:(?:(?:7[01]\d|90)\d{4})$(*MARK:1))/',
        '/^(?=(?:(?:2|7\d\d|90)\d{4})$)(?:(?:(?:7[01]\d|90)\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:2))(?:(\d{2})(\d{3}))$(*MARK:0)|(?=(?:90))(?:(\d{2})(\d{4}))$(*MARK:1)|(?=(?:7))(?:(\d{2})(\d{5}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '00';
}

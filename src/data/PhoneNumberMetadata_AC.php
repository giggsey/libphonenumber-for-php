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
class PhoneNumberMetadata_AC extends PhoneMetadata
{
    protected const ID = 'AC';
    protected const COUNTRY_CODE = 247;
    protected const GENERAL_DESC = ['(?:[01589]\d|[2-467])\d{4}', null, [5, 6], []];
    protected const MOBILE = ['[2-47]\d{4}', '40123', [5], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['6\d{4}', '62889', [5], []];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['(?:0[1-9]|[1589]\d)\d{4}', '542011', [6], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:(?:[01589]\d|[2-467])\d{4})$)(?:(?=(?:6\d{4})$)(?:[2-47]\d{4})$(*MARK:2)|(?:6\d{4})$(*MARK:0)|(?:[2-47]\d{4})$(*MARK:1))/',
        '/^(?=(?:(?:[01589]\d|[2-467])\d{4})$)(?:(?:(?:0[1-9]|[1589]\d)\d{4})$(*MARK:9))/',
    ];

    protected ?string $internationalPrefix = '00';
}

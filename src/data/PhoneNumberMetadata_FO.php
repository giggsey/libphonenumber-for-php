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
class PhoneNumberMetadata_FO extends PhoneMetadata
{
    protected const ID = 'FO';
    protected const COUNTRY_CODE = 298;
    protected const GENERAL_DESC = ['[2-9]\d{5}', null, [6], []];
    protected const MOBILE = ['(?:[27][1-9]|5\d|9[16])\d{4}', '211234', [], []];
    protected const PREMIUM_RATE = ['90(?:[13-5][15-7]|2[125-7]|9\d)\d\d', '901123', [], []];
    protected const FIXED_LINE = ['(?:20|[34]\d|8[19])\d{4}', '201234', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})', '$1 $2 $3', ['[2-9]'], null, '$CC $1', false]];
    protected const TOLL_FREE = ['80[257-9]\d{3}', '802123', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['6[0-36]\d{4}', '601234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:[2-9]\d{5})$)(?:(?:90(?:[13-5][15-7]|2[125-7]|9\d)\d\d)$(*MARK:4)|(?:80[257-9]\d{3})$(*MARK:3)|(?:6[0-36]\d{4})$(*MARK:6)|(?=(?:(?:20|[34]\d|8[19])\d{4})$)(?:(?:[27][1-9]|5\d|9[16])\d{4})$(*MARK:2)|(?:(?:20|[34]\d|8[19])\d{4})$(*MARK:0)|(?:(?:[27][1-9]|5\d|9[16])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-9]))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '(10(?:01|[12]0|88))';
    protected ?string $internationalPrefix = '00';
}

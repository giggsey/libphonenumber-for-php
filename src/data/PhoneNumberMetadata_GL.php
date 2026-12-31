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
class PhoneNumberMetadata_GL extends PhoneMetadata
{
    protected const ID = 'GL';
    protected const COUNTRY_CODE = 299;
    protected const GENERAL_DESC = ['(?:19|[2-689]\d|70)\d{4}', null, [6], []];
    protected const MOBILE = ['[245]\d{5}', '221234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:19|3[1-7]|[68][1-9]|70|9\d)\d{4}', '321000', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})', '$1 $2 $3', ['19|[2-9]'], null, null, false]];
    protected const TOLL_FREE = ['80\d{4}', '801234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['3[89]\d{4}', '381234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:19|[2-689]\d|70)\d{4})$)(?:(?:80\d{4})$(*MARK:3)|(?:3[89]\d{4})$(*MARK:6)|(?=(?:(?:19|3[1-7]|[68][1-9]|70|9\d)\d{4})$)(?:[245]\d{5})$(*MARK:2)|(?:(?:19|3[1-7]|[68][1-9]|70|9\d)\d{4})$(*MARK:0)|(?:[245]\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:19|[2-9]))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

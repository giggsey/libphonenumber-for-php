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
class PhoneNumberMetadata_BJ extends PhoneMetadata
{
    protected const ID = 'BJ';
    protected const COUNTRY_CODE = 229;
    protected const GENERAL_DESC = ['01\d{8}', null, [10], []];
    protected const MOBILE = ['01(?:2[5-9]|[4-69]\d)\d{6}', '0195123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['012\d{7}', '0120211234', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['0'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:01\d{8})$)(?:(?=(?:012\d{7})$)(?:01(?:2[5-9]|[4-69]\d)\d{6})$(*MARK:2)|(?:012\d{7})$(*MARK:0)|(?:01(?:2[5-9]|[4-69]\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:0))(?:(\d{2})(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}

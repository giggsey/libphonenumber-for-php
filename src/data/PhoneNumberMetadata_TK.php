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
class PhoneNumberMetadata_TK extends PhoneMetadata
{
    protected const ID = 'TK';
    protected const COUNTRY_CODE = 690;
    protected const GENERAL_DESC = ['[2-47]\d{3,6}', null, [4, 5, 6, 7], []];
    protected const MOBILE = ['7[2-4]\d{2,5}', '7290', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:2[2-4]|[34]\d)\d{2,5}', '3101', [], []];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        4 => '/^(?=(?:[2-47]\d{3,6})$)(?:(?=(?:(?:2[2-4]|[34]\d)\d{2,5})$)(?:7[2-4]\d{2,5})$(*MARK:2)|(?:(?:2[2-4]|[34]\d)\d{2,5})$(*MARK:0)|(?:7[2-4]\d{2,5})$(*MARK:1))/',
        '/^(?=(?:[2-47]\d{3,6})$)(?:(?=(?:(?:2[2-4]|[34]\d)\d{2,5})$)(?:7[2-4]\d{2,5})$(*MARK:2)|(?:(?:2[2-4]|[34]\d)\d{2,5})$(*MARK:0)|(?:7[2-4]\d{2,5})$(*MARK:1))/',
        '/^(?=(?:[2-47]\d{3,6})$)(?:(?=(?:(?:2[2-4]|[34]\d)\d{2,5})$)(?:7[2-4]\d{2,5})$(*MARK:2)|(?:(?:2[2-4]|[34]\d)\d{2,5})$(*MARK:0)|(?:7[2-4]\d{2,5})$(*MARK:1))/',
        '/^(?=(?:[2-47]\d{3,6})$)(?:(?=(?:(?:2[2-4]|[34]\d)\d{2,5})$)(?:7[2-4]\d{2,5})$(*MARK:2)|(?:(?:2[2-4]|[34]\d)\d{2,5})$(*MARK:0)|(?:7[2-4]\d{2,5})$(*MARK:1))/',
    ];

    protected ?string $internationalPrefix = '00';
}

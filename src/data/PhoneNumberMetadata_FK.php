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
class PhoneNumberMetadata_FK extends PhoneMetadata
{
    protected const ID = 'FK';
    protected const COUNTRY_CODE = 500;
    protected const GENERAL_DESC = ['[2-7]\d{4}', null, [5], []];
    protected const MOBILE = ['[56]\d{4}', '51234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[2-47]\d{4}', '31234', [], []];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:[2-7]\d{4})$)(?:(?=(?:[2-47]\d{4})$)(?:[56]\d{4})$(*MARK:2)|(?:[2-47]\d{4})$(*MARK:0)|(?:[56]\d{4})$(*MARK:1))/',
    ];

    protected ?string $internationalPrefix = '00';
}

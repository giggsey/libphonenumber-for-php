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
class PhoneNumberMetadata_IO extends PhoneMetadata
{
    protected const ID = 'IO';
    protected const COUNTRY_CODE = 246;
    protected const GENERAL_DESC = ['3\d{6}', null, [7], []];
    protected const MOBILE = ['38\d{5}', '3801234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['37\d{5}', '3709100', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['3'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:3\d{6})$)(?:(?=(?:37\d{5})$)(?:38\d{5})$(*MARK:2)|(?:37\d{5})$(*MARK:0)|(?:38\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:3))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

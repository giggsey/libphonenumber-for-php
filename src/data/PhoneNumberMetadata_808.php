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
class PhoneNumberMetadata_808 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 808;
    protected const GENERAL_DESC = ['[1-9]\d{7}', null, [8], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];
    protected const NUMBER_FORMAT = [['(\d{4})(\d{4})', '$1 $2', ['[1-9]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = ['[1-9]\d{7}', '12345678', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [8 => '/^(?=(?:[1-9]\d{7})$)(?:(?:[1-9]\d{7})$(*MARK:5))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[1-9]))(?:(\d{4})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '';
    protected bool $sameMobileAndFixedLinePattern = true;
}

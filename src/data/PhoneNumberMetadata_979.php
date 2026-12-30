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
class PhoneNumberMetadata_979 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 979;
    protected const GENERAL_DESC = ['[1359]\d{8}', null, [9], [8]];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = ['[1359]\d{8}', '123456789', [], [8]];
    protected const FIXED_LINE = [];
    protected const NUMBER_FORMAT = [['(\d)(\d{4})(\d{4})', '$1 $2 $3', ['[1359]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [9 => '/^(?=(?:[1359]\d{8})$)(?:(?:[1359]\d{8})$(*MARK:4))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[1359]))(?:(\d)(\d{4})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '';
    protected bool $sameMobileAndFixedLinePattern = true;
}

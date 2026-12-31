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
class PhoneNumberMetadata_888 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 888;
    protected const GENERAL_DESC = ['\d{11}', null, [11], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{3})(\d{5})', '$1 $2 $3', [], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['\d{11}', '12345678901', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [11 => '/^(?=(?:\d{11})$)(?:(?:\d{11})$(*MARK:9))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?:(\d{3})(\d{3})(\d{5}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '';
    protected bool $sameMobileAndFixedLinePattern = true;
}

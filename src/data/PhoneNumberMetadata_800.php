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
class PhoneNumberMetadata_800 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 800;
    protected const GENERAL_DESC = ['(?:00|[1-9]\d)\d{6}', null, [8], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];
    protected const NUMBER_FORMAT = [['(\d{4})(\d{4})', '$1 $2', ['\d'], null, null, false]];
    protected const TOLL_FREE = ['(?:00|[1-9]\d)\d{6}', '12345678', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [8 => '/^(?=(?:(?:00|[1-9]\d)\d{6})$)(?:(?:(?:00|[1-9]\d)\d{6})$(*MARK:3))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:\d))(?:(\d{4})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '';
    protected bool $sameMobileAndFixedLinePattern = true;
}

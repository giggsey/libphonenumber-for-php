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
class PhoneNumberMetadata_878 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 878;
    protected const GENERAL_DESC = ['10\d{10}', null, [12], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{5})(\d{5})', '$1 $2 $3', ['1'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['10\d{10}', '101234567890', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [12 => '/^(?=(?:10\d{10})$)(?:(?:10\d{10})$(*MARK:6))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:1))(?:(\d{2})(\d{5})(\d{5}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '';
    protected bool $sameMobileAndFixedLinePattern = true;
}

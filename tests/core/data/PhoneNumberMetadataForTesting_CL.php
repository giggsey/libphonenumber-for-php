<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\Tests\core\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class PhoneNumberMetadataForTesting_CL extends PhoneMetadata
{
    protected const ID = 'CL';
    protected const COUNTRY_CODE = 56;
    protected const GENERAL_DESC = ['12300\d{6}', null, [11], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];
    protected const NUMBER_FORMAT = [['(\d{4})(\d{3})(\d{4})', '$1 $2 $3', ['1'], null, null, false]];
    protected const TOLL_FREE = ['12300\d{6}', '12300123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [11 => '/^(?=(?:12300\d{6})$)(?:(?:12300\d{6})$(*MARK:3))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:1))(?:(\d{4})(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '(?:0|123)0';
    protected bool $sameMobileAndFixedLinePattern = true;
}

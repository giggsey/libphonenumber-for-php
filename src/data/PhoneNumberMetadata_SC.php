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
class PhoneNumberMetadata_SC extends PhoneMetadata
{
    protected const ID = 'SC';
    protected const COUNTRY_CODE = 248;
    protected const GENERAL_DESC = ['(?:[2489]\d|64)\d{5}', null, [7], []];
    protected const MOBILE = ['2[125-8]\d{5}', '2510123', [], []];
    protected const PREMIUM_RATE = ['85\d{5}', '8512345', [], []];
    protected const FIXED_LINE = ['4[2-46]\d{5}', '4217123', [], []];
    protected const NUMBER_FORMAT = [['(\d)(\d{3})(\d{3})', '$1 $2 $3', ['[246]|9[57]'], null, null, false]];
    protected const TOLL_FREE = ['800[08]\d{3}', '8000000', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['971\d{4}|(?:64|95)\d{5}', '6412345', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[2489]\d|64)\d{5})$)(?:(?:85\d{5})$(*MARK:4)|(?:800[08]\d{3})$(*MARK:3)|(?:971\d{4}|(?:64|95)\d{5})$(*MARK:6)|(?=(?:4[2-46]\d{5})$)(?:2[125-8]\d{5})$(*MARK:2)|(?:4[2-46]\d{5})$(*MARK:0)|(?:2[125-8]\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[246]|9[57]))(?:(\d)(\d{3})(\d{3}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '010|0[0-2]';
    protected ?string $preferredInternationalPrefix = '00';
}

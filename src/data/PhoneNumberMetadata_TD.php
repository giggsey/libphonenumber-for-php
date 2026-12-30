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
class PhoneNumberMetadata_TD extends PhoneMetadata
{
    protected const ID = 'TD';
    protected const COUNTRY_CODE = 235;
    protected const GENERAL_DESC = ['(?:22|[3689]\d|77)\d{6}', null, [8], []];
    protected const MOBILE = ['(?:3[01]|[69]\d|77|8[5-7])\d{6}', '63012345', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['22(?:[37-9]0|5[0-5]|6[89])\d{4}', '22501234', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[236-9]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:22|[3689]\d|77)\d{6})$)(?:(?=(?:22(?:[37-9]0|5[0-5]|6[89])\d{4})$)(?:(?:3[01]|[69]\d|77|8[5-7])\d{6})$(*MARK:2)|(?:22(?:[37-9]0|5[0-5]|6[89])\d{4})$(*MARK:0)|(?:(?:3[01]|[69]\d|77|8[5-7])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[236-9]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00|16';
    protected ?string $preferredInternationalPrefix = '00';
}

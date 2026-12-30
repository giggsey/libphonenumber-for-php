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
class PhoneNumberMetadata_TG extends PhoneMetadata
{
    protected const ID = 'TG';
    protected const COUNTRY_CODE = 228;
    protected const GENERAL_DESC = ['[279]\d{7}', null, [8], []];
    protected const MOBILE = ['(?:7[0-389]|9[0-36-9])\d{6}', '90112345', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2(?:2[2-7]|3[23]|4[45]|55|6[67]|77)\d{5}', '22212345', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[279]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[279]\d{7})$)(?:(?=(?:2(?:2[2-7]|3[23]|4[45]|55|6[67]|77)\d{5})$)(?:(?:7[0-389]|9[0-36-9])\d{6})$(*MARK:2)|(?:2(?:2[2-7]|3[23]|4[45]|55|6[67]|77)\d{5})$(*MARK:0)|(?:(?:7[0-389]|9[0-36-9])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[279]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

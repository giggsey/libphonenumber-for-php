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
class PhoneNumberMetadata_DJ extends PhoneMetadata
{
    protected const ID = 'DJ';
    protected const COUNTRY_CODE = 253;
    protected const GENERAL_DESC = ['(?:2\d|77)\d{6}', null, [8], []];
    protected const MOBILE = ['77\d{6}', '77831001', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2(?:1[2-5]|7[45])\d{5}', '21360003', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[27]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:2\d|77)\d{6})$)(?:(?=(?:2(?:1[2-5]|7[45])\d{5})$)(?:77\d{6})$(*MARK:2)|(?:2(?:1[2-5]|7[45])\d{5})$(*MARK:0)|(?:77\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[27]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

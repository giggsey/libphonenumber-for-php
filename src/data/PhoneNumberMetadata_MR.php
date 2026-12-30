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
class PhoneNumberMetadata_MR extends PhoneMetadata
{
    protected const ID = 'MR';
    protected const COUNTRY_CODE = 222;
    protected const GENERAL_DESC = ['800\d{5}|(?:[2-4]\d|77)\d{6}', null, [8], []];
    protected const MOBILE = ['(?:[2-4][0-46-9]|77)\d{6}', '22123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:25[08]|35\d|45[1-7])\d{5}', '35123456', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[2-478]'], null, null, false]];
    protected const TOLL_FREE = ['800\d{5}', '80012345', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:800\d{5}|(?:[2-4]\d|77)\d{6})$)(?:(?:800\d{5})$(*MARK:3)|(?=(?:(?:25[08]|35\d|45[1-7])\d{5})$)(?:(?:[2-4][0-46-9]|77)\d{6})$(*MARK:2)|(?:(?:25[08]|35\d|45[1-7])\d{5})$(*MARK:0)|(?:(?:[2-4][0-46-9]|77)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-478]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

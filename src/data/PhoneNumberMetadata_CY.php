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
class PhoneNumberMetadata_CY extends PhoneMetadata
{
    protected const ID = 'CY';
    protected const COUNTRY_CODE = 357;
    protected const GENERAL_DESC = ['(?:[279]\d|[58]0)\d{6}', null, [8], []];
    protected const MOBILE = ['9(?:10|[4-79]\d)\d{5}', '96123456', [], []];
    protected const PREMIUM_RATE = ['90[09]\d{5}', '90012345', [], []];
    protected const FIXED_LINE = ['2[2-6]\d{6}', '22345678', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{6})', '$1 $2', ['[257-9]'], null, null, false]];
    protected const TOLL_FREE = ['800\d{5}', '80001234', [], []];
    protected const SHARED_COST = ['80[1-9]\d{5}', '80112345', [], []];
    protected const PERSONAL_NUMBER = ['700\d{5}', '70012345', [], []];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['(?:50|77)\d{6}', '77123456', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[279]\d|[58]0)\d{6})$)(?:(?:90[09]\d{5})$(*MARK:4)|(?:800\d{5})$(*MARK:3)|(?:80[1-9]\d{5})$(*MARK:5)|(?:700\d{5})$(*MARK:7)|(?:(?:50|77)\d{6})$(*MARK:9)|(?=(?:2[2-6]\d{6})$)(?:9(?:10|[4-79]\d)\d{5})$(*MARK:2)|(?:2[2-6]\d{6})$(*MARK:0)|(?:9(?:10|[4-79]\d)\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[257-9]))(?:(\d{2})(\d{6}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}

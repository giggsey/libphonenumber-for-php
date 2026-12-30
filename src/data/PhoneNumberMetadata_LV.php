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
class PhoneNumberMetadata_LV extends PhoneMetadata
{
    protected const ID = 'LV';
    protected const COUNTRY_CODE = 371;
    protected const GENERAL_DESC = ['(?:[268]\d|78|90)\d{6}', null, [8], []];

    protected const MOBILE = [
        '2333[0-8]\d{3}|2(?:[0-24-9]\d\d|3(?:0[07]|[14-9]\d|2[02-9]|3[0-24-9]))\d{4}',
        '21234567',
        [],
        [],
    ];

    protected const PREMIUM_RATE = ['90\d{6}', '90123456', [], []];
    protected const FIXED_LINE = ['6\d{7}', '63123456', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[2679]|8[01]'], null, null, false]];
    protected const TOLL_FREE = ['80\d{6}', '80123456', [], []];
    protected const SHARED_COST = ['81\d{6}', '81123456', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[268]\d|78|90)\d{6})$)(?:(?:90\d{6})$(*MARK:4)|(?:80\d{6})$(*MARK:3)|(?:81\d{6})$(*MARK:5)|(?=(?:6\d{7})$)(?:2333[0-8]\d{3}|2(?:[0-24-9]\d\d|3(?:0[07]|[14-9]\d|2[02-9]|3[0-24-9]))\d{4})$(*MARK:2)|(?:6\d{7})$(*MARK:0)|(?:2333[0-8]\d{3}|2(?:[0-24-9]\d\d|3(?:0[07]|[14-9]\d|2[02-9]|3[0-24-9]))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2679]|8[01]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}

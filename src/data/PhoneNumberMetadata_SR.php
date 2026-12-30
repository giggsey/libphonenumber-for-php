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
class PhoneNumberMetadata_SR extends PhoneMetadata
{
    protected const ID = 'SR';
    protected const COUNTRY_CODE = 597;
    protected const GENERAL_DESC = ['(?:[2-5]|[6-9]\d)\d{5}', null, [6, 7], []];
    protected const MOBILE = ['(?:6[08]|7[1-79]|8[1-9])\d{5}', '7412345', [7], []];
    protected const PREMIUM_RATE = ['90\d{5}', '9012345', [7], []];
    protected const FIXED_LINE = ['(?:2[1-3]|3[0-7]|4\d|5[2-578])\d{4}', '211234', [6], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})', '$1-$2-$3', ['56'], null, null, false],
        ['(\d{3})(\d{3})', '$1-$2', ['[2-5]'], null, null, false],
        ['(\d{3})(\d{4})', '$1-$2', ['[6-9]'], null, null, false],
    ];

    protected const TOLL_FREE = ['80\d{5}', '8012345', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:56|91\d)\d{4}', '561234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:[2-5]|[6-9]\d)\d{5})$)(?:(?:(?:56|91\d)\d{4})$(*MARK:6)|(?:(?:2[1-3]|3[0-7]|4\d|5[2-578])\d{4})$(*MARK:0))/',
        '/^(?=(?:(?:[2-5]|[6-9]\d)\d{5})$)(?:(?:90\d{5})$(*MARK:4)|(?:80\d{5})$(*MARK:3)|(?:(?:56|91\d)\d{4})$(*MARK:6)|(?:(?:6[08]|7[1-79]|8[1-9])\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:56))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:[2-5]))(?:(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[6-9]))(?:(\d{3})(\d{4}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '00';
}

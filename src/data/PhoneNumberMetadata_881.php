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
class PhoneNumberMetadata_881 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 881;
    protected const GENERAL_DESC = ['6\d{9}|[0-36-9]\d{8}', null, [9, 10], []];
    protected const MOBILE = ['6\d{9}|[0-36-9]\d{8}', '612345678', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{5})', '$1 $2 $3', ['[0-37-9]'], null, null, false],
        ['(\d)(\d{3})(\d{5,6})', '$1 $2 $3', ['6'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:6\d{9}|[0-36-9]\d{8})$)(?:(?:6\d{9}|[0-36-9]\d{8})$(*MARK:1))/',
        '/^(?=(?:6\d{9}|[0-36-9]\d{8})$)(?:(?:6\d{9}|[0-36-9]\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[0-37-9]))(?:(\d)(\d{3})(\d{5}))$(*MARK:0)|(?=(?:6))(?:(\d)(\d{3})(\d{5,6}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '';
}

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
class PhoneNumberMetadata_ST extends PhoneMetadata
{
    protected const ID = 'ST';
    protected const COUNTRY_CODE = 239;
    protected const GENERAL_DESC = ['(?:22|9\d)\d{5}', null, [7], []];
    protected const MOBILE = ['900[5-9]\d{3}|9(?:0[1-9]|[89]\d)\d{4}', '9812345', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['22\d{5}', '2221234', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['[29]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:22|9\d)\d{5})$)(?:(?=(?:22\d{5})$)(?:900[5-9]\d{3}|9(?:0[1-9]|[89]\d)\d{4})$(*MARK:2)|(?:22\d{5})$(*MARK:0)|(?:900[5-9]\d{3}|9(?:0[1-9]|[89]\d)\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[29]))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

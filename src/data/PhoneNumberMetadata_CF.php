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
class PhoneNumberMetadata_CF extends PhoneMetadata
{
    protected const ID = 'CF';
    protected const COUNTRY_CODE = 236;
    protected const GENERAL_DESC = ['8776\d{4}|(?:[27]\d|61)\d{6}', null, [8], []];
    protected const MOBILE = ['7[02-7]\d{6}', '70012345', [], []];
    protected const PREMIUM_RATE = ['8776\d{4}', '87761234', [], []];
    protected const FIXED_LINE = ['(?:2[12]|61)\d{6}', '21612345', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[26-8]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:8776\d{4}|(?:[27]\d|61)\d{6})$)(?:(?:8776\d{4})$(*MARK:4)|(?=(?:(?:2[12]|61)\d{6})$)(?:7[02-7]\d{6})$(*MARK:2)|(?:(?:2[12]|61)\d{6})$(*MARK:0)|(?:7[02-7]\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[26-8]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

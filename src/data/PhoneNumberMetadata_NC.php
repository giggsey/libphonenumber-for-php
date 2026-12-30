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
class PhoneNumberMetadata_NC extends PhoneMetadata
{
    protected const ID = 'NC';
    protected const COUNTRY_CODE = 687;
    protected const GENERAL_DESC = ['(?:050|[2-57-9]\d\d)\d{3}', null, [6], []];
    protected const MOBILE = ['(?:[579]\d|8[0-79])\d{4}', '751234', [], []];
    protected const PREMIUM_RATE = ['36\d{4}', '366711', [], []];
    protected const FIXED_LINE = ['(?:2[03-9]|3[0-5]|4[1-7]|88)\d{4}', '201234', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})', '$1', ['5[6-8]'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})', '$1.$2.$3', ['[02-57-9]'], null, null, false],
    ];

    protected const TOLL_FREE = ['050\d{3}', '050012', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const INTL_NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})', '$1.$2.$3', ['[02-57-9]'], null, null, false]];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:050|[2-57-9]\d\d)\d{3})$)(?:(?:36\d{4})$(*MARK:4)|(?:050\d{3})$(*MARK:3)|(?=(?:(?:2[03-9]|3[0-5]|4[1-7]|88)\d{4})$)(?:(?:[579]\d|8[0-79])\d{4})$(*MARK:2)|(?:(?:2[03-9]|3[0-5]|4[1-7]|88)\d{4})$(*MARK:0)|(?:(?:[579]\d|8[0-79])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:5[6-8]))(?:(\d{3}))$(*MARK:0)|(?=(?:[02-57-9]))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[02-57-9]))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

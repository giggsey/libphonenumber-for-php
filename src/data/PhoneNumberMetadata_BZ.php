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
class PhoneNumberMetadata_BZ extends PhoneMetadata
{
    protected const ID = 'BZ';
    protected const COUNTRY_CODE = 501;
    protected const GENERAL_DESC = ['(?:0800\d|[2-8])\d{6}', null, [7, 11], []];
    protected const MOBILE = ['6[0-35-7]\d{5}', '6221234', [7], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:2(?:[02]\d|36|[68]0)|[3-58](?:[02]\d|[68]0)|7(?:[02]\d|32|[68]0))\d{4}',
        '2221234',
        [7],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1-$2', ['[2-8]'], null, null, false],
        ['(\d)(\d{3})(\d{4})(\d{3})', '$1-$2-$3-$4', ['0'], null, null, false],
    ];

    protected const TOLL_FREE = ['0800\d{7}', '08001234123', [11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:0800\d|[2-8])\d{6})$)(?:(?=(?:(?:2(?:[02]\d|36|[68]0)|[3-58](?:[02]\d|[68]0)|7(?:[02]\d|32|[68]0))\d{4})$)(?:6[0-35-7]\d{5})$(*MARK:2)|(?:(?:2(?:[02]\d|36|[68]0)|[3-58](?:[02]\d|[68]0)|7(?:[02]\d|32|[68]0))\d{4})$(*MARK:0)|(?:6[0-35-7]\d{5})$(*MARK:1))/',
        11 => '/^(?=(?:(?:0800\d|[2-8])\d{6})$)(?:(?:0800\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-8]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:0))(?:(\d)(\d{3})(\d{4})(\d{3}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}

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
class PhoneNumberMetadata_GQ extends PhoneMetadata
{
    protected const ID = 'GQ';
    protected const COUNTRY_CODE = 240;
    protected const GENERAL_DESC = ['222\d{6}|(?:3\d|55|[89]0)\d{7}', null, [9], []];
    protected const MOBILE = ['(?:222|55\d)\d{6}', '222123456', [], []];
    protected const PREMIUM_RATE = ['90\d[1-9]\d{5}', '900123456', [], []];
    protected const FIXED_LINE = ['33[0-24-9]\d[46]\d{4}|3(?:33|5\d)\d[7-9]\d{4}', '333091234', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[235]'], null, null, false],
        ['(\d{3})(\d{6})', '$1 $2', ['[89]'], null, null, false],
    ];

    protected const TOLL_FREE = ['80\d[1-9]\d{5}', '800123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:222\d{6}|(?:3\d|55|[89]0)\d{7})$)(?:(?:90\d[1-9]\d{5})$(*MARK:4)|(?:80\d[1-9]\d{5})$(*MARK:3)|(?=(?:33[0-24-9]\d[46]\d{4}|3(?:33|5\d)\d[7-9]\d{4})$)(?:(?:222|55\d)\d{6})$(*MARK:2)|(?:33[0-24-9]\d[46]\d{4}|3(?:33|5\d)\d[7-9]\d{4})$(*MARK:0)|(?:(?:222|55\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[235]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[89]))(?:(\d{3})(\d{6}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}

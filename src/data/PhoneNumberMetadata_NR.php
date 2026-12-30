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
class PhoneNumberMetadata_NR extends PhoneMetadata
{
    protected const ID = 'NR';
    protected const COUNTRY_CODE = 674;
    protected const GENERAL_DESC = ['(?:222|444|(?:55|8\d)\d|666|777|999)\d{4}', null, [7], []];
    protected const MOBILE = ['(?:222|55[3-9]|666|777|8\d\d|999)\d{4}', '5551234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['444\d{4}', '4441234', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['[24-9]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:222|444|(?:55|8\d)\d|666|777|999)\d{4})$)(?:(?=(?:444\d{4})$)(?:(?:222|55[3-9]|666|777|8\d\d|999)\d{4})$(*MARK:2)|(?:444\d{4})$(*MARK:0)|(?:(?:222|55[3-9]|666|777|8\d\d|999)\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[24-9]))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}

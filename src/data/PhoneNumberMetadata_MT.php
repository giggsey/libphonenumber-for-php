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
class PhoneNumberMetadata_MT extends PhoneMetadata
{
    protected const ID = 'MT';
    protected const COUNTRY_CODE = 356;
    protected const GENERAL_DESC = ['3550\d{4}|(?:[2579]\d\d|800)\d{5}', null, [8], []];
    protected const MOBILE = ['(?:7(?:210|[79]\d\d)|9(?:[29]\d\d|69[67]|8(?:1[1-3]|89|97)))\d{4}', '96961234', [], []];
    protected const PREMIUM_RATE = ['5(?:0(?:0(?:37|43)|(?:6\d|70|9[0168])\d)|[12]\d0[1-5])\d{3}', '50037123', [], []];
    protected const FIXED_LINE = ['20(?:3[1-4]|6[059])\d{4}|2(?:0[19]|[1-357]\d|60)\d{5}', '21001234', [], []];
    protected const NUMBER_FORMAT = [['(\d{4})(\d{4})', '$1 $2', ['[2357-9]'], null, null, false]];
    protected const TOLL_FREE = ['800(?:02|[3467]\d)\d{3}', '80071234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['3550\d{4}', '35501234', [], []];
    protected const PAGER = ['7117\d{4}', '71171234', [], []];
    protected const UAN = ['501\d{5}', '50112345', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:3550\d{4}|(?:[2579]\d\d|800)\d{5})$)(?:(?:5(?:0(?:0(?:37|43)|(?:6\d|70|9[0168])\d)|[12]\d0[1-5])\d{3})$(*MARK:4)|(?:800(?:02|[3467]\d)\d{3})$(*MARK:3)|(?:3550\d{4})$(*MARK:6)|(?:7117\d{4})$(*MARK:8)|(?:501\d{5})$(*MARK:9)|(?=(?:20(?:3[1-4]|6[059])\d{4}|2(?:0[19]|[1-357]\d|60)\d{5})$)(?:(?:7(?:210|[79]\d\d)|9(?:[29]\d\d|69[67]|8(?:1[1-3]|89|97)))\d{4})$(*MARK:2)|(?:20(?:3[1-4]|6[059])\d{4}|2(?:0[19]|[1-357]\d|60)\d{5})$(*MARK:0)|(?:(?:7(?:210|[79]\d\d)|9(?:[29]\d\d|69[67]|8(?:1[1-3]|89|97)))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2357-9]))(?:(\d{4})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}

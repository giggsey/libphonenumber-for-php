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
class PhoneNumberMetadata_PE extends PhoneMetadata
{
    protected const ID = 'PE';
    protected const COUNTRY_CODE = 51;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[14-8]|9\d)\d{7}', null, [8, 9], [6, 7]];
    protected const MOBILE = ['9\d{8}', '912345678', [9], []];
    protected const PREMIUM_RATE = ['805\d{5}', '80512345', [8], []];

    protected const FIXED_LINE = [
        '(?:(?:19[02-68]|(?:4[34]|5[14])[0-8]|687)\d|7(?:173|(?:3[0-8]|55)\d)|8(?:10[05689]|6(?:0[06-9]|1[6-9]|29)|7(?:0[0569]|[56]0)))\d{4}|(?:1[0-8]|4[12]|5[236]|6[1-7]|7[246]|8[2-4])\d{6}',
        '11234567',
        [8],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{5})', '$1 $2', ['80'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d)(\d{7})', '$1 $2', ['1'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d{2})(\d{6})', '$1 $2', ['[4-8]'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['9'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{5}', '80012345', [8], []];
    protected const SHARED_COST = ['801\d{5}', '80112345', [8], []];
    protected const PERSONAL_NUMBER = ['80[24]\d{5}', '80212345', [8], []];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[14-8]|9\d)\d{7})$)(?:(?:805\d{5})$(*MARK:4)|(?:800\d{5})$(*MARK:3)|(?:801\d{5})$(*MARK:5)|(?:80[24]\d{5})$(*MARK:7)|(?:(?:(?:19[02-68]|(?:4[34]|5[14])[0-8]|687)\d|7(?:173|(?:3[0-8]|55)\d)|8(?:10[05689]|6(?:0[06-9]|1[6-9]|29)|7(?:0[0569]|[56]0)))\d{4}|(?:1[0-8]|4[12]|5[236]|6[1-7]|7[246]|8[2-4])\d{6})$(*MARK:0))/',
        '/^(?=(?:(?:[14-8]|9\d)\d{7})$)(?:(?:9\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:80))(?:(\d{3})(\d{5}))$(*MARK:0)|(?=(?:1))(?:(\d)(\d{7}))$(*MARK:1)|(?=(?:[4-8]))(?:(\d{2})(\d{6}))$(*MARK:2)|(?=(?:9))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00|19(?:1[124]|77|90)00';
    protected ?string $preferredInternationalPrefix = '00';
    protected ?string $preferredExtnPrefix = ' Anexo ';
    protected bool $mobileNumberPortableRegion = true;
}

<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\Tests\core\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class PhoneNumberMetadataForTesting_JP extends PhoneMetadata
{
    protected const ID = 'JP';
    protected const COUNTRY_CODE = 81;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['07\d{5}|[1-357-9]\d{3,10}', null, [4, 5, 6, 7, 8, 9, 10, 11], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['07\d{5}|[1-357-9]\d{3,10}', '0712345', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', ['[57-9]0'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{2})(\d{3})(\d{4})', '$1 $2 $3 $4', ['[57-9]0'], '0$1', null, false, '0$1 $2 $3 $4'],
        [
            '(\d{2})(\d{3})(\d{4})',
            '$1 $2 $3',
            ['111|222|333', '(?:111|222|333)1', '(?:111|222|333)11'],
            '0$1',
            null,
            false,
            '0$1 $2 $3',
        ],
        [
            '(\d{4})(\d)(\d{4})',
            '$1 $2 $3',
            ['222|333', '2221|3332', '22212|3332', '222120|3332'],
            '0$1',
            null,
            false,
            '0$1 $2 $3',
        ],
        ['(\d{3})(\d{2})(\d{4})', '$1 $2 $3', ['[23]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{4})', '$1-$2', ['077'], '0$1', null, false, '0$1-$2'],
        ['(\d{4})', '*$1', ['[23]'], '$1', null, false, '*$1'],
    ];

    protected const TOLL_FREE = ['0777[01]\d{2}', '0777012', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['[23]\d{3}', '2123', [4], []];

    protected const NUMBER_TYPE_PATTERNS = [
        4 => '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
        '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
        '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
        '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:0777[01]\d{2})$(*MARK:3)|(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
        '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
        '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
        '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
        '/^(?=(?:07\d{5}|[1-357-9]\d{3,10})$)(?:(?:07\d{5}|[1-357-9]\d{3,10})$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[57-9]0))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:0)|(?=(?:[57-9]0))(?:(\d{2})(\d{2})(\d{3})(\d{4}))$(*MARK:1)|(?=(?:(?:111|222|333)11))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:222120|3332))(?:(\d{4})(\d)(\d{4}))$(*MARK:3)|(?=(?:[23]))(?:(\d{3})(\d{2})(\d{4}))$(*MARK:4)|(?=(?:077))(?:(\d{3})(\d{4}))$(*MARK:5)|(?=(?:[23]))(?:(\d{4}))$(*MARK:6))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '010';
}

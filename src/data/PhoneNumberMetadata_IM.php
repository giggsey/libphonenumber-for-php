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
class PhoneNumberMetadata_IM extends PhoneMetadata
{
    protected const ID = 'IM';
    protected const COUNTRY_CODE = 44;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['1624\d{6}|(?:[3578]\d|90)\d{8}', null, [10], [6]];
    protected const MOBILE = ['76245[06]\d{4}|7(?:4576|[59]24\d|62(?:0\d|4[0-4689]))\d{5}', '7924123456', [], []];
    protected const PREMIUM_RATE = ['8(?:440[49]06|72299\d)\d{3}|(?:8(?:45|70)|90[0167])624\d{4}', '9016247890', [], []];
    protected const FIXED_LINE = ['1624(?:230|[5-8]\d\d)\d{3}', '1624756789', [], [6]];
    protected const TOLL_FREE = ['808162\d{4}', '8081624567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = ['70\d{8}', '7012345678', [], []];
    protected const VOIP = ['56\d{8}', '5612345678', [], []];
    protected const PAGER = [];
    protected const UAN = ['3440[49]06\d{3}|(?:3(?:08162|3\d{4}|45624|7(?:0624|2299))|55\d{4})\d{4}', '5512345678', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:1624\d{6}|(?:[3578]\d|90)\d{8})$)(?:(?:8(?:440[49]06|72299\d)\d{3}|(?:8(?:45|70)|90[0167])624\d{4})$(*MARK:4)|(?:808162\d{4})$(*MARK:3)|(?:56\d{8})$(*MARK:6)|(?:70\d{8})$(*MARK:7)|(?:3440[49]06\d{3}|(?:3(?:08162|3\d{4}|45624|7(?:0624|2299))|55\d{4})\d{4})$(*MARK:9)|(?=(?:1624(?:230|[5-8]\d\d)\d{3})$)(?:76245[06]\d{4}|7(?:4576|[59]24\d|62(?:0\d|4[0-4689]))\d{5})$(*MARK:2)|(?:1624(?:230|[5-8]\d\d)\d{3})$(*MARK:0)|(?:76245[06]\d{4}|7(?:4576|[59]24\d|62(?:0\d|4[0-4689]))\d{5})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '([25-8]\d{5})$|0|180020';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '1624$1';
}

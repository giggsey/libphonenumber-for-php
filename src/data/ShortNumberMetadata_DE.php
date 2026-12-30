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
class ShortNumberMetadata_DE extends PhoneMetadata
{
    protected const ID = 'DE';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-46-8]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11(?:[02]|6\d{3})', '110', [3, 6], []];
    protected const EMERGENCY = ['11[02]', '110', [3], []];

    protected const SHORT_CODE = [
        '11(?:[025]|6(?:00[06]|1(?:1[167]|23))|800\d)|22(?:044|5(?:43|80)|7700|922)|33(?:11|3[34])|44844|600\d\d|7(?:0\d{3}|464)|80808|118\d\d',
        '110',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];

    protected const CARRIER_SPECIFIC = [
        '(?:33[13]|746)\d|(?:22(?:[059]|7\d)|(?:44|80)8|600|70\d)\d\d',
        '3310',
        [4, 5, 6],
        [],
    ];

    protected const SMS_SERVICES = ['(?:333|746)\d|(?:22(?:[059]|7\d)|(?:44|80)8|600|70\d)\d\d', '3330', [4, 5, 6], []];

    protected ?string $internationalPrefix = '';
}

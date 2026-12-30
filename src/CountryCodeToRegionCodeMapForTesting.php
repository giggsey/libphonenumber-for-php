<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber;

/**
 * @internal
 */
class CountryCodeToRegionCodeMapForTesting
{
    /**
     * A mapping from a country code to the region codes which denote the
     * country/region represented by that country code. In the case of multiple
     * countries sharing a calling code, such as the NANPA countries, the one
     * indicated with "isMainCountryForCode" in the metadata should be first.
     * @var array<int,string[]>
     */
    public const COUNTRY_CODE_TO_REGION_CODE_MAP_FOR_TESTING = [
        1 => ['US', 'BB', 'BS', 'CA'],
        7 => ['RU'],
        33 => ['FR'],
        39 => ['IT'],
        44 => ['GB', 'GG'],
        46 => ['SE'],
        48 => ['PL'],
        49 => ['DE'],
        52 => ['MX'],
        54 => ['AR'],
        55 => ['BR'],
        56 => ['CL'],
        57 => ['CO'],
        61 => ['AU', 'CC', 'CX'],
        64 => ['NZ'],
        65 => ['SG'],
        81 => ['JP'],
        82 => ['KR'],
        86 => ['CN'],
        244 => ['AO'],
        262 => ['RE', 'YT'],
        290 => ['TA'],
        374 => ['AM'],
        375 => ['BY'],
        376 => ['AD'],
        800 => ['001'],
        882 => ['001'],
        971 => ['AE'],
        979 => ['001'],
        998 => ['UZ'],
    ];

    /**
     * Every region code in the map except the non-geographical "001", as keys, in the order of the map.
     * @var array<string,true>
     */
    public const SUPPORTED_REGIONS = [
        'US' => true,
        'BB' => true,
        'BS' => true,
        'CA' => true,
        'RU' => true,
        'FR' => true,
        'IT' => true,
        'GB' => true,
        'GG' => true,
        'SE' => true,
        'PL' => true,
        'DE' => true,
        'MX' => true,
        'AR' => true,
        'BR' => true,
        'CL' => true,
        'CO' => true,
        'AU' => true,
        'CC' => true,
        'CX' => true,
        'NZ' => true,
        'SG' => true,
        'JP' => true,
        'KR' => true,
        'CN' => true,
        'AO' => true,
        'RE' => true,
        'YT' => true,
        'TA' => true,
        'AM' => true,
        'BY' => true,
        'AD' => true,
        'AE' => true,
        'UZ' => true,
    ];

    /**
     * The country codes in the map that belong to a non-geographical entity.
     * @var int[]
     */
    public const NON_GEOGRAPHICAL_COUNTRY_CODES = [800, 882, 979];

    /**
     * The leading digits of each region that has them, so they can be checked without loading the
     * metadata of the region.
     * @var array<string,string>
     */
    public const LEADING_DIGITS = ['RE' => '262|6(?:9[23]|47)|8', 'YT' => '269|639'];
}

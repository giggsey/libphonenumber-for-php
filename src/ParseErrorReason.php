<?php

declare(strict_types=1);

namespace libphonenumber;

/**
 * The exact reason why parsing failed. More specific than the error type of NumberParseException.
 *
 * The value is the English message, which may be reworded in any version. To translate the message,
 * use the case or its name, which do not change. New reasons may be added in later versions.
 */
enum ParseErrorReason: string
{
    /**
     * The input is longer than the parser accepts, before looking for a number in it.
     */
    case INPUT_TOO_LONG = 'The string supplied was too long to parse.';
    /**
     * The input does not look like a phone number.
     */
    case NOT_A_NUMBER = 'The string supplied did not seem to be a phone number.';
    /**
     * The RFC3966 phone-context parameter is invalid.
     */
    case INVALID_PHONE_CONTEXT = 'The phone-context value is invalid.';
    /**
     * The number is not in international format, and no supported region was given.
     */
    case INVALID_DEFAULT_REGION = 'Missing or invalid default region.';
    /**
     * The digits after the international dialing prefix are not a known country calling code.
     */
    case UNKNOWN_COUNTRY_CODE_AFTER_IDD = 'Country calling code supplied was not recognised.';
    /**
     * The digits after the plus sign are not a known country calling code.
     */
    case UNKNOWN_COUNTRY_CODE_AFTER_PLUS = 'Could not interpret numbers after plus-sign.';
    /**
     * Too few digits after the international dialing prefix or plus sign.
     */
    case TOO_SHORT_AFTER_IDD = 'Phone number had an IDD, but after this was not long enough to be a viable phone number.';
    /**
     * Fewer digits than any valid phone number.
     */
    case TOO_SHORT = 'The string supplied is too short to be a phone number.';
    /**
     * More digits than any valid phone number.
     */
    case TOO_LONG = 'The string supplied is too long to be a phone number.';
}

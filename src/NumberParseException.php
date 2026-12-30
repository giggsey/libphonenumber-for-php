<?php

declare(strict_types=1);

namespace libphonenumber;

use Exception;
use Throwable;

/**
 * Generic exception class for errors encountered when parsing phone numbers.
 * @author Lara Rennie
 * @no-named-arguments
 */
class NumberParseException extends Exception
{
    /**
     * The country code supplied did not belong to a supported country or non-geographical entity.
     */
    public const INVALID_COUNTRY_CODE = 0;
    /**
     * This indicates the string passed is not a valid number. Either the string had less than 3
     * digits in it or had an invalid phone-context parameter. More specifically, the number failed
     * to match the regular expression VALID_PHONE_NUMBER, RFC3966_GLOBAL_NUMBER_DIGITS, or
     * RFC3966_DOMAINNAME in PhoneNumberUtil
     */
    public const NOT_A_NUMBER = 1;
    /**
     * This indicates the string started with an international dialing prefix, but after this was
     * stripped from the number, had less digits than any valid phone number (including country
     * code) could have.
     */
    public const TOO_SHORT_AFTER_IDD = 2;
    /**
     * This indicates the string, after any country code has been stripped, had less digits than any
     * valid phone number could have.
     */
    public const TOO_SHORT_NSN = 3;
    /**
     * This indicates the string had more digits than any valid phone number could have.
     */
    public const TOO_LONG = 4;

    protected int $errorType;

    protected ?ParseErrorReason $reason = null;

    /**
     * @param int $errorType
     * @param string $message
     */
    public function __construct($errorType, $message, ?Throwable $previous = null, ?ParseErrorReason $reason = null)
    {
        parent::__construct($message, $errorType, $previous);
        $this->message = $message;
        $this->errorType = $errorType;
        $this->reason = $reason;
    }

    /**
     * Creates the exception with the error type and the message that belong to the reason.
     * @internal
     */
    public static function fromReason(ParseErrorReason $reason): self
    {
        $errorType = match ($reason) {
            ParseErrorReason::INVALID_DEFAULT_REGION,
            ParseErrorReason::UNKNOWN_COUNTRY_CODE_AFTER_PLUS,
            ParseErrorReason::UNKNOWN_COUNTRY_CODE_AFTER_IDD => self::INVALID_COUNTRY_CODE,
            ParseErrorReason::NOT_A_NUMBER,
            ParseErrorReason::INVALID_PHONE_CONTEXT => self::NOT_A_NUMBER,
            ParseErrorReason::TOO_SHORT_AFTER_IDD => self::TOO_SHORT_AFTER_IDD,
            ParseErrorReason::TOO_SHORT => self::TOO_SHORT_NSN,
            ParseErrorReason::INPUT_TOO_LONG,
            ParseErrorReason::TOO_LONG => self::TOO_LONG,
        };

        return new self($errorType, $reason->value, null, $reason);
    }

    /**
     * Returns the error type of the exception that has been thrown.
     */
    public function getErrorType(): int
    {
        return $this->errorType;
    }

    /**
     * Returns the exact reason why parsing failed, which is more specific than the error type and does
     * not depend on the text of the message. Null if the exception was created without a reason, which
     * PhoneNumberUtil never does.
     */
    public function getReason(): ?ParseErrorReason
    {
        return $this->reason;
    }

    public function __toString(): string
    {
        return 'Error type: ' . $this->errorType . '. ' . $this->message;
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use Exception;
use libphonenumber\NumberParseException;
use libphonenumber\ParseErrorReason;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function array_column;
use function serialize;
use function str_repeat;
use function unserialize;

class NumberParseExceptionTest extends TestCase
{
    /**
     * The names are written out as strings on purpose: users store them as translation keys, so they
     * must never change.
     *
     * @return array<string,array{string,string|null,int,ParseErrorReason}>
     */
    public static function parseErrors(): array
    {
        return [
            'INPUT_TOO_LONG' => [str_repeat('1', 251), 'GB', NumberParseException::TOO_LONG, ParseErrorReason::INPUT_TOO_LONG],
            'NOT_A_NUMBER' => ['hello', 'GB', NumberParseException::NOT_A_NUMBER, ParseErrorReason::NOT_A_NUMBER],
            'INVALID_PHONE_CONTEXT' => ['tel:2034567890;phone-context=', 'GB', NumberParseException::NOT_A_NUMBER, ParseErrorReason::INVALID_PHONE_CONTEXT],
            'INVALID_DEFAULT_REGION' => ['020 3456 7890', null, NumberParseException::INVALID_COUNTRY_CODE, ParseErrorReason::INVALID_DEFAULT_REGION],
            'UNKNOWN_COUNTRY_CODE_AFTER_IDD' => ['00 999 20 3456 7890', 'GB', NumberParseException::INVALID_COUNTRY_CODE, ParseErrorReason::UNKNOWN_COUNTRY_CODE_AFTER_IDD],
            'UNKNOWN_COUNTRY_CODE_AFTER_PLUS' => ['+999 20 3456 7890', 'GB', NumberParseException::INVALID_COUNTRY_CODE, ParseErrorReason::UNKNOWN_COUNTRY_CODE_AFTER_PLUS],
            'TOO_SHORT_AFTER_IDD' => ['0044', 'GB', NumberParseException::TOO_SHORT_AFTER_IDD, ParseErrorReason::TOO_SHORT_AFTER_IDD],
            'TOO_SHORT' => ['+44 1', 'GB', NumberParseException::TOO_SHORT_NSN, ParseErrorReason::TOO_SHORT],
            'TOO_LONG' => ['+44 123456789012345678', 'GB', NumberParseException::TOO_LONG, ParseErrorReason::TOO_LONG],
        ];
    }

    #[DataProvider('parseErrors')]
    public function testParseErrorHasTypeAndReason(string $number, ?string $region, int $type, ParseErrorReason $reason): void
    {
        self::assertSame($this->dataName(), $reason->name);

        try {
            PhoneNumberUtil::getInstance()->parse($number, $region);
            self::fail('Expected a NumberParseException');
        } catch (NumberParseException $e) {
            self::assertSame($type, $e->getErrorType());
            self::assertSame($reason, $e->getReason());
            self::assertSame($reason->value, $e->getMessage());
        }
    }

    public function testEveryReasonIsCovered(): void
    {
        self::assertEqualsCanonicalizing(ParseErrorReason::cases(), array_column(self::parseErrors(), 3));
    }

    public function testReasonIsOptional(): void
    {
        $previous = new Exception('previous');
        $exception = new NumberParseException(NumberParseException::TOO_LONG, 'message', $previous);

        self::assertNull($exception->getReason());
        self::assertSame($previous, $exception->getPrevious());
        self::assertSame('Error type: 4. message', (string) $exception);
    }

    public function testReasonSurvivesSerialization(): void
    {
        $exception = unserialize(serialize(
            new NumberParseException(NumberParseException::TOO_LONG, 'message', null, ParseErrorReason::TOO_LONG)
        ));

        self::assertInstanceOf(NumberParseException::class, $exception);
        self::assertSame(ParseErrorReason::TOO_LONG, $exception->getReason());
    }
}

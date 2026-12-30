<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use Iterator;
use libphonenumber\Leniency;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberMatcher;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\ValidationResult;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function array_map;
use function escapeshellarg;
use function exec;
use function implode;
use function iterator_to_array;
use function json_decode;
use function mb_internal_encoding;
use function mb_str_split;
use function var_export;

use const JSON_THROW_ON_ERROR;
use const PHP_BINARY;

/**
 * The results must not depend on the internal encoding of the application, or on whether the mbstring
 * extension or its polyfill provides the mb_*() functions.
 */
class MbstringTest extends TestCase
{
    private string $internalEncoding;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->internalEncoding = mb_internal_encoding();
    }

    protected function tearDown(): void
    {
        mb_internal_encoding($this->internalEncoding);
    }

    /**
     * @return Iterator<string, array{string}>
     */
    public static function internalEncodings(): Iterator
    {
        foreach (['UTF-8', 'EUC-JP', 'SJIS', 'BIG-5', 'ISO-8859-1', 'Windows-1252', 'UTF-16'] as $encoding) {
            yield $encoding => [$encoding];
        }
    }

    #[DataProvider('internalEncodings')]
    public function testParseDoesNotDependOnInternalEncoding(string $encoding): void
    {
        mb_internal_encoding($encoding);
        $phoneUtil = PhoneNumberUtil::getInstance();

        $arabic = $phoneUtil->parse('+٤٤ ٢٠ ٧٩٤٦ ٠٠٠٠', 'GB');
        self::assertSame('+442079460000', $phoneUtil->format($arabic, PhoneNumberFormat::E164));

        $fullWidth = $phoneUtil->parse('＋３９　０２　１２３４　５６７８', 'IT');
        self::assertSame('+390212345678', $phoneUtil->format($fullWidth, PhoneNumberFormat::E164));

        $extension = $phoneUtil->parse('٠٢٠ ٧٩٤٦ ٠٠٠٠ доб. ٥٥', 'GB');
        self::assertSame('٥٥', $extension->getExtension());
        self::assertSame('020 7946 0000', $phoneUtil->format($extension->clearExtension(), PhoneNumberFormat::NATIONAL));
    }

    #[DataProvider('internalEncodings')]
    public function testFindNumbersDoesNotDependOnInternalEncoding(string $encoding): void
    {
        mb_internal_encoding($encoding);

        $matches = iterator_to_array(
            PhoneNumberUtil::getInstance()->findNumbers('café éé 020 7946 0000 et ０２０ ７９４６ ０００１ là', 'GB', Leniency::VALID()),
            false,
        );

        self::assertCount(2, $matches);
        self::assertSame('020 7946 0000', $matches[0]->rawString());
        self::assertSame(8, $matches[0]->start());
        self::assertSame(21, $matches[0]->end());
        self::assertSame('０２０ ７９４６ ０００１', $matches[1]->rawString());
        self::assertSame(25, $matches[1]->start());
        self::assertSame(38, $matches[1]->end());
    }

    #[DataProvider('internalEncodings')]
    public function testAsYouTypeFormatterDoesNotDependOnInternalEncoding(string $encoding): void
    {
        mb_internal_encoding($encoding);

        $formatter = PhoneNumberUtil::getInstance()->getAsYouTypeFormatter('US');
        $output = '';
        foreach (mb_str_split('６５０２５３００００', 1, 'UTF-8') as $digit) {
            $output = $formatter->inputDigitAndRememberPosition($digit);
        }

        self::assertSame('(650) 253-0000', $output);
        self::assertSame(14, $formatter->getRememberedPosition());
    }

    /**
     * @return Iterator<string, array{string, bool}>
     */
    public static function textsAfterANumber(): Iterator
    {
        yield 'a letter of two bytes' => ['é or', false];
        yield 'a currency symbol of two bytes' => ['£ or', false];
        yield 'a currency symbol of three bytes' => ['€ or', false];
        yield 'a currency symbol that starts with the byte 0xE0' => ['฿ or', false];
        yield 'a currency symbol of four bytes' => ["\u{1E2FF} or", false];
        yield 'a letter behind a character of two bytes' => ['»or', true];
        yield 'a letter behind a character of three bytes' => ['”or', true];
        yield 'a letter behind a character of four bytes' => ['😀or', true];
    }

    #[DataProvider('textsAfterANumber')]
    public function testFindNumbersLooksAtOneCharacterAfterTheNumber(string $text, bool $found): void
    {
        $matches = iterator_to_array(
            PhoneNumberUtil::getInstance()->findNumbers('020 7946 0000' . $text, 'GB', Leniency::VALID()),
            false,
        );

        self::assertCount($found ? 1 : 0, $matches);
    }

    public function testGroupsOfANumberWithWideCharacters(): void
    {
        $phoneUtil = PhoneNumberUtil::getInstance();
        $number = $phoneUtil->parse('+442079460000', null, null, true);
        $groups = ['20', '7946', '0000'];

        self::assertTrue(PhoneNumberMatcher::allNumberGroupsRemainGrouped($phoneUtil, $number, '＋44　20　7946　0000', $groups));
        self::assertTrue(PhoneNumberMatcher::allNumberGroupsRemainGrouped($phoneUtil, $number, '＋442079460000', $groups));
        self::assertFalse(PhoneNumberMatcher::allNumberGroupsRemainGrouped($phoneUtil, $number, '＋44　207946　0000', $groups));

        // The last group is not the extension.
        $number->setExtension('0000');
        self::assertFalse(PhoneNumberMatcher::allNumberGroupsRemainGrouped($phoneUtil, $number, '＋44　20　7946　0000', $groups));
    }

    public function testSlashesInANumberWithWideCharacters(): void
    {
        $number = PhoneNumberUtil::getInstance()->parse('+442079460000', null, null, true);
        self::assertFalse(PhoneNumberMatcher::containsMoreThanOneSlashInNationalNumber($number, '＋４４/20/79460000'));
        self::assertTrue(PhoneNumberMatcher::containsMoreThanOneSlashInNationalNumber($number, '＋４４/20//79460000'));

        $number = PhoneNumberUtil::getInstance()->parse('02079460000', 'GB', null, true);
        self::assertFalse(PhoneNumberMatcher::containsMoreThanOneSlashInNationalNumber($number, '０２０/79460000'));
        self::assertTrue(PhoneNumberMatcher::containsMoreThanOneSlashInNationalNumber($number, '０２０/7946/0000'));
    }

    public function testXInANumberWithWideCharacters(): void
    {
        $phoneUtil = PhoneNumberUtil::getInstance();

        // The "x" of an extension. The last character does not count.
        $number = $phoneUtil->parse('020 7946 0000 x5', 'GB');
        self::assertTrue(PhoneNumberMatcher::containsOnlyValidXChars($number, '０２０　７９４６　００００　x5', $phoneUtil));
        self::assertTrue(PhoneNumberMatcher::containsOnlyValidXChars($number, '０２０　７９４６　００００　x5x', $phoneUtil));
        $number->clearExtension();
        self::assertFalse(PhoneNumberMatcher::containsOnlyValidXChars($number, '０２０　７９４６　００００　x5', $phoneUtil));

        // The "xx" that stands for a carrier code
        $number = $phoneUtil->parse('(0xx) 1187654321', 'AR');
        self::assertTrue(PhoneNumberMatcher::containsOnlyValidXChars($number, '（0xx）　1187654321', $phoneUtil));
    }

    public function testLengthOfANationalNumberWithWideDigits(): void
    {
        $number = (new PhoneNumber())->setCountryCode(44)->setNationalNumber('２０７９４６００００');

        self::assertSame(ValidationResult::IS_POSSIBLE, PhoneNumberUtil::getInstance()->isPossibleNumberWithReason($number));
        self::assertSame(ValidationResult::IS_POSSIBLE, PhoneNumberUtilWithoutShortcuts::getInstance()->isPossibleNumberWithReason($number));
    }

    /**
     * PHPUnit needs the extension, and PHP can have it built in. So the numbers are searched in another
     * process that disables the functions of the extension, and the polyfill then defines them.
     */
    public function testFindNumbersWithoutTheExtension(): void
    {
        $texts = [
            'Tel 020 7946 0000 - économie',
            'Ruf 0171 1234567 (für Notfälle)',
            '020 7946 0000é€',
            '020 7946 0000 😀',
            '020 7946 0000',
        ];

        $code = 'set_error_handler(static function (int $level, string $message): never { throw new ErrorException($message); }, E_WARNING | E_NOTICE);'
            . 'require ' . var_export(__DIR__ . '/../../vendor/autoload.php', true) . ';'
            . '$result = [(new ReflectionFunction("mb_substr"))->isUserDefined()];'
            . 'foreach (' . var_export($texts, true) . ' as $text) {'
            . '    $result[] = array_map('
            . '        static fn($match) => $match->rawString(),'
            . '        iterator_to_array(libphonenumber\PhoneNumberUtil::getInstance()->findNumbers($text, "GB"), false),'
            . '    );'
            . '}'
            . 'echo json_encode($result);';

        $disabled = 'mb_scrub,mb_str_split,mb_strlen,mb_strpos,mb_strrpos,mb_strtoupper,mb_substr';
        $command = [PHP_BINARY, '-d', 'display_errors=stderr', '-d', 'disable_functions=' . $disabled, '-r', $code];
        exec(implode(' ', array_map(escapeshellarg(...), $command)), $lines, $exitCode);
        $output = implode('', $lines);

        self::assertSame(0, $exitCode, $output);
        self::assertSame(
            [true, ['020 7946 0000'], [], [], ['020 7946 0000'], ['020 7946 0000']],
            json_decode($output, true, 512, JSON_THROW_ON_ERROR),
        );
    }
}

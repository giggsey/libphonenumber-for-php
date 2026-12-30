<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function dechex;
use function iterator_to_array;
use function mb_chr;
use function preg_match;

/**
 * Digits of every script must be read as digits, as Java's Character.digit() does.
 */
class UnicodeDigitsTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function numbersInOtherScripts(): array
    {
        return [
            'Devanagari' => ['०२२ २३४५ ६७८९', 'IN', '+912223456789'],
            'Bengali' => ['০১৭১২ ৩৪৫৬৭৮', 'BD', '+8801712345678'],
            'Thai' => ['๐๒ ๒๓๔ ๕๖๗๘', 'TH', '+6622345678'],
            'Myanmar' => ['၀၁ ၂၃၄ ၅၆၇', 'MM', '+951234567'],
            'Khmer with a plus sign' => ['+៨៥៥ ២៣ ៧៥៦ ៧៨៩', 'KH', '+85523756789'],
            'one digit in another script' => ['650 253 000०', 'US', '+16502530000'],
        ];
    }

    #[DataProvider('numbersInOtherScripts')]
    public function testParseAndFind(string $text, string $region, string $expected): void
    {
        self::assertSame($expected, $this->phoneUtil->format($this->phoneUtil->parse($text, $region), PhoneNumberFormat::E164));

        $matches = iterator_to_array($this->phoneUtil->findNumbers("- {$text} -", $region), false);
        self::assertCount(1, $matches);
        self::assertSame($expected, $this->phoneUtil->format($matches[0]->number(), PhoneNumberFormat::E164));
    }

    public function testAsYouTypeFormatter(): void
    {
        $formatter = $this->phoneUtil->getAsYouTypeFormatter('IN');
        $output = '';
        foreach (['०', '२', '२', '२', '३', '४', '५', '६', '७', '८', '९'] as $digit) {
            $output = $formatter->inputDigit($digit);
        }

        self::assertSame('022 2345 6789', $output);
    }

    public function testEveryDigitOfTheBasicMultilingualPlane(): void
    {
        $expected = 0;
        for ($codePoint = 0x80; $codePoint <= 0xFFFF; $codePoint++) {
            $character = mb_chr($codePoint, 'UTF-8');
            if ($character === false || preg_match('/\p{Nd}/u', $character) !== 1) {
                continue;
            }
            // Each script has its digits in order, zero to nine.
            self::assertSame((string) $expected, PhoneNumberUtil::normalizeDigitsOnly($character), dechex($codePoint));
            $expected = ($expected + 1) % 10;
        }
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\PhoneNumberMatcher;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function iterator_to_array;

/**
 * findNumbers() skips a number that touches a Latin letter. The letters and marks of other scripts
 * must not count as Latin.
 */
class LatinLetterNextToNumberTest extends TestCase
{
    /**
     * @return array<string, array{string, string, string}>
     */
    public static function textsWithoutLatinLetters(): array
    {
        return [
            'Thai vowel sign before the number' => ['โทรที่02 234 5678', 'TH', '02 234 5678'],
            'Devanagari vowel sign before the number' => ['नंबर है:कृ022 2345 6789', 'IN', '022 2345 6789'],
            'Hebrew point before the number' => ["\u{05D1}\u{05B0}03-123-4567", 'IL', '03-123-4567'],
            'Arabic mark after the number' => ["030 123456\u{064B}", 'DE', '030 123456'],
        ];
    }

    #[DataProvider('textsWithoutLatinLetters')]
    public function testNumberIsFound(string $text, string $region, string $expected): void
    {
        PhoneNumberUtil::resetInstance();
        $matches = iterator_to_array(PhoneNumberUtil::getInstance()->findNumbers($text, $region), false);

        self::assertCount(1, $matches);
        self::assertSame($expected, $matches[0]->rawString());
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function letters(): array
    {
        return [
            'Latin Extended-B' => ["\u{0192}", true],
            'Latin Extended Additional' => ["\u{1EA1}", true],
            'combining acute accent' => ["\u{0301}", true],
            'micro sign, a letter in the Latin-1 block' => ["\u{00B5}", true],
            'multiplication sign' => ["\u{00D7}", false],
            'Thai mai ek' => ["\u{0E48}", false],
            'Arabic fathatan' => ["\u{064B}", false],
            'Devanagari sign visarga' => ["\u{0903}", false],
            'full-width a' => ["\u{FF41}", false],
        ];
    }

    #[DataProvider('letters')]
    public function testIsLatinLetter(string $letter, bool $expected): void
    {
        self::assertSame($expected, PhoneNumberMatcher::isLatinLetter($letter));
    }
}

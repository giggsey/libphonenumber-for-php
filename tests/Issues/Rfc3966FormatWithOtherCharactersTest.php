<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\Matcher;
use libphonenumber\NumberFormat;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function mb_check_encoding;

/**
 * For RFC3966, the punctuation of a formatted number is replaced with dashes. The punctuation has
 * characters of more than one byte, so the search has to be by character, as in Java. Searched by
 * bytes, a format of the caller with a character such as "€" came out with half of that character.
 */
class Rfc3966FormatWithOtherCharactersTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function formats(): array
    {
        return [
            'euro sign' => ['$1€$2 $3', 'tel:+1-650€253-0000'],
            'thin space' => ["$1\u{2009}$2\u{2009}$3", "tel:+1-650\u{2009}253\u{2009}0000"],
            'narrow no-break space' => ["$1\u{202F}$2\u{202F}$3", "tel:+1-650\u{202F}253\u{202F}0000"],
            'middle dot' => ['$1·$2·$3', 'tel:+1-650·253·0000'],
            'accented letter' => ['é$1é$2é$3é', 'tel:+1-é650é253é0000é'],
            'Cyrillic letters' => ['$1 доб $2$3', 'tel:+1-650-доб-2530000'],
            'Chinese characters' => ['$1内线$2$3', 'tel:+1-650内线2530000'],
            'emoji' => ['$1📞$2$3', 'tel:+1-650📞2530000'],
            'full-width digit' => ['１$1$2$3', 'tel:+1-１6502530000'],
            // These are punctuation of a phone number, so they become dashes
            'en dash' => ['$1–$2–$3', 'tel:+1-650-253-0000'],
            'no-break space' => ["$1\u{00A0}$2\u{00A0}$3", 'tel:+1-650-253-0000'],
            'full-width brackets' => ['（$1） $2-$3', 'tel:+1-650-253-0000'],
            'hyphen and horizontal bar' => ["$1\u{2010}$2\u{2015}$3", 'tel:+1-650-253-0000'],
            'spaces' => ['$1 $2 $3', 'tel:+1-650-253-0000'],
        ];
    }

    #[DataProvider('formats')]
    public function testFormatByPattern(string $format, string $expected): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();

        $numberFormat = (new NumberFormat())->setPattern('(\d{3})(\d{3})(\d{4})')->setFormat($format);
        $formatted = $phoneUtil->formatByPattern($phoneUtil->parse('+16502530000'), PhoneNumberFormat::RFC3966, [$numberFormat]);

        self::assertTrue(mb_check_encoding($formatted, 'UTF-8'));
        self::assertSame($expected, $formatted);
    }

    public function testNationalPrefixRuleWithOtherCharacters(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();

        $numberFormat = (new NumberFormat())
            ->setPattern('(\d{2})(\d{4})(\d{4})')
            ->setFormat('$1€$2 $3')
            ->setNationalPrefixFormattingRule('($NP$FG)');
        $number = $phoneUtil->parse('020 3456 7890', 'GB');

        self::assertSame('tel:+44-20€3456-7890', $phoneUtil->formatByPattern($number, PhoneNumberFormat::RFC3966, [$numberFormat]));
        self::assertSame('(020)€3456 7890', $phoneUtil->formatByPattern($number, PhoneNumberFormat::NATIONAL, [$numberFormat]));
    }

    public function testMatcherReplacesByCharacter(): void
    {
        // "€" and the hyphen "‐" have their first two bytes in common
        self::assertSame('1€2', (new Matcher("[\u{2010}]+", '1€2'))->replaceAll('-'));
        self::assertSame('1-2€', (new Matcher("[\u{2010}]+", "1\u{2010}\u{2010}2€"))->replaceAll('-'));
        self::assertSame("1-\u{2010}2", (new Matcher("[\u{2010}]", "1\u{2010}\u{2010}2"))->replaceFirst('-'));
        // A pattern of ASCII characters is searched as before
        self::assertSame('1-2€', (new Matcher('[ .]+', '1 . 2€'))->replaceAll('-'));
    }

    public function testSubjectThatIsNotValidUtf8IsStillSearched(): void
    {
        // By bytes, as before: each of the three bytes of the hyphen is replaced
        self::assertSame("1---2\xFF", (new Matcher("[\u{2010}]", "1\u{2010}2\xFF"))->replaceAll('-'));
        self::assertSame("1-2-3\xFF", (new Matcher("/|\u{2010}", "1/2\u{2010}3\xFF"))->replaceAll('-'));
    }

    public function testPatternThatIsNotValidUtf8IsStillSearched(): void
    {
        self::assertSame('1-2', (new Matcher("\xB7", "1\xB72"))->replaceAll('-'));
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\Leniency;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function iterator_to_array;

/**
 * Java's \d matches ASCII digits only, and Java looks for a lower case "x" at the start of a second
 * number. findNumbers() must do the same.
 */
class MatcherPatternsTest extends TestCase
{
    /**
     * @return array<string, array{string, string, string, ?string}>
     */
    public static function texts(): array
    {
        return [
            'digits that look like a date' => ['+６７８ ２２１/２/３/１２', 'VU', '+６７８ ２２１/２/３/１２', null],
            'digits that look like page numbers' => ['1-０(０２１２) ３４５ ６ ８９', 'TR', '1-０(０２１２) ３４５ ６ ８９', null],
            'upper case X' => ['5012 3456/X77', 'LS', '5012 3456/X77', '77'],
            'lower case x' => ['5012 3456/x77', 'LS', '5012 3456', null],
        ];
    }

    #[DataProvider('texts')]
    public function testFindNumbers(string $text, string $region, string $expected, ?string $extension): void
    {
        PhoneNumberUtil::resetInstance();
        $matches = iterator_to_array(
            PhoneNumberUtil::getInstance()->findNumbers($text, $region, Leniency::POSSIBLE()),
            false
        );

        self::assertCount(1, $matches);
        self::assertSame($expected, $matches[0]->rawString());
        self::assertSame($extension, $matches[0]->number()->getExtension());
    }
}

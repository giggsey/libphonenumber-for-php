<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\Leniency;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function iterator_to_array;

/**
 * EXACT_GROUPING must find a number when characters that are not digits follow its last group.
 */
class ExactGroupingTrailingCharactersTest extends TestCase
{
    /**
     * @return array<string, array{string, string, ?string}>
     */
    public static function texts(): array
    {
        return [
            'x after the number' => ['+373-22-212-345x(0802) 12345', '+373-22-212-345x', null],
            '# after the extension' => ['+1 264-235-1234 ext 7#', '+1 264-235-1234 ext 7#', '7'],
        ];
    }

    #[DataProvider('texts')]
    public function testFindNumbers(string $text, string $expected, ?string $extension): void
    {
        PhoneNumberUtil::resetInstance();
        $matches = iterator_to_array(
            PhoneNumberUtil::getInstance()->findNumbers($text, 'US', Leniency::EXACT_GROUPING()),
            false
        );

        self::assertCount(1, $matches);
        self::assertSame($expected, $matches[0]->rawString());
        self::assertSame($extension, $matches[0]->number()->getExtension());
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\Matcher;
use libphonenumber\MatcherAPIInterface;
use libphonenumber\PhoneNumberDesc;
use libphonenumber\RegexBasedMatcher;
use PHPUnit\Framework\TestCase;

use function strlen;

class MatcherTest extends TestCase
{
    public function testRegexBasedMatcher(): void
    {
        $this->checkMatcherBehavesAsExpected(new RegexBasedMatcher());
    }

    public function testFindReportsCharacterAndByteOffsets(): void
    {
        // é and ß are two bytes each.
        $matcher = new Matcher('\\d+', 'é1ß22');

        self::assertTrue($matcher->find());
        self::assertSame('1', $matcher->group());
        self::assertSame([1, 2], [$matcher->start(), $matcher->end()]);
        self::assertSame([2, 3], [$matcher->startByteOffset(), $matcher->endByteOffset()]);

        self::assertTrue($matcher->find());
        self::assertSame('22', $matcher->group());
        self::assertSame([3, 5], [$matcher->start(), $matcher->end()]);
        self::assertSame([5, 7], [$matcher->startByteOffset(), $matcher->endByteOffset()]);

        self::assertFalse($matcher->find());

        // A search can start at a character offset, or at a byte offset, in any order.
        self::assertTrue($matcher->find(3));
        self::assertSame('22', $matcher->group());
        self::assertTrue($matcher->findFromByteOffset(2));
        self::assertSame([1, 2], [$matcher->start(), $matcher->end()]);
        self::assertTrue($matcher->findFromByteOffset(5));
        self::assertSame([3, 5], [$matcher->start(), $matcher->end()]);
        self::assertFalse($matcher->find(5));
    }

    public function testGroupThatDidNotTakePartHasNoOffsets(): void
    {
        $matcher = new Matcher('(a)|(b)', 'éb');

        self::assertTrue($matcher->find());
        self::assertSame('', $matcher->group(1));
        self::assertSame(-1, $matcher->start(1));
        self::assertSame(-1, $matcher->end(1));
        self::assertSame('b', $matcher->group(2));
        self::assertSame([1, 2], [$matcher->start(2), $matcher->end(2)]);
    }

    public function testMalformedUtf8IsCleanedBeforeSearching(): void
    {
        // Each malformed sequence becomes one "?" character.
        $matcher = new Matcher('\\d+', "\xFF\xFE1\xE4\xB8" . '22');

        self::assertTrue($matcher->find());
        self::assertSame('1', $matcher->group());
        self::assertSame([2, 3], [$matcher->start(), $matcher->end()]);
        self::assertTrue($matcher->find());
        self::assertSame('22', $matcher->group());
        self::assertSame([4, 6], [$matcher->start(), $matcher->end()]);
    }

    public function testResetClearsSearchIndexAndGroups(): void
    {
        $matcher = new Matcher('\\d+', '123');
        self::assertTrue($matcher->find());
        self::assertSame('123', $matcher->group());

        // Previous searchIndex is byte offset 3, which is inside the second 'é' in 'éé9'.
        $matcher = $matcher->reset('éé9');
        self::assertSame([null, null, null], [$matcher->group(), $matcher->start(), $matcher->end()]);
        self::assertTrue($matcher->find());
        self::assertSame('9', $matcher->group());
        self::assertSame([2, 3], [$matcher->start(), $matcher->end()]);
        self::assertSame([4, 5], [$matcher->startByteOffset(), $matcher->endByteOffset()]);

        // Resetting to a shorter subject also searches from the start.
        $matcher = $matcher->reset('9');
        self::assertNull($matcher->group());
        self::assertTrue($matcher->find());
        self::assertSame('9', $matcher->group());
        self::assertSame([0, 1], [$matcher->start(), $matcher->end()]);
    }

    private function checkMatcherBehavesAsExpected(MatcherAPIInterface $matcher): void
    {
        $desc = $this->createDesc('');

        // Test if there is no matcher data.
        self::assertInvalid($matcher, '1', $desc);

        $desc = $this->createDesc('9\\d{2}');
        self::assertInvalid($matcher, '91', $desc);
        self::assertInvalid($matcher, '81', $desc);
        self::assertMatched($matcher, '911', $desc);
        self::assertInvalid($matcher, '811', $desc);
        self::assertTooLong($matcher, '9111', $desc);
        self::assertInvalid($matcher, '8111', $desc);

        $desc = $this->createDesc('\\d{1,2}');
        self::assertMatched($matcher, '2', $desc);
        self::assertMatched($matcher, '20', $desc);

        $desc = $this->createDesc('20?');
        self::assertMatched($matcher, '2', $desc);
        self::assertMatched($matcher, '20', $desc);

        $desc = $this->createDesc('2|20');
        self::assertMatched($matcher, '2', $desc);
        // Subtle case where lookingAt() and matches() result in different ends().
        self::assertMatched($matcher, '20', $desc);
    }

    /**
     * Helper method to set national number fields in the PhoneNumberDesc proto. Empty fields won't be
     * set.
     */
    private function createDesc(string $nationalNumberPattern): PhoneNumberDesc
    {
        $desc = new PhoneNumberDesc();
        if (strlen($nationalNumberPattern) > 0) {
            $desc->setNationalNumberPattern($nationalNumberPattern);
        }

        return $desc;
    }

    private function assertMatched(MatcherAPIInterface $matcher, string $number, PhoneNumberDesc $desc): void
    {
        self::assertTrue($matcher->matchNationalNumber($number, $desc, false), "{$number} should have matched {$this->descToString($desc)}");
        self::assertTrue($matcher->matchNationalNumber($number, $desc, true), "{$number} should have matched {$this->descToString($desc)}");
    }

    private function assertInvalid(MatcherAPIInterface $matcher, string $number, PhoneNumberDesc $desc): void
    {
        self::assertFalse($matcher->matchNationalNumber($number, $desc, false), "{$number} should not have matched {$this->descToString($desc)}");
        self::assertFalse($matcher->matchNationalNumber($number, $desc, true), "{$number} should  not have matched {$this->descToString($desc)}");
    }

    private function assertTooLong(MatcherAPIInterface $matcher, string $number, PhoneNumberDesc $desc): void
    {
        self::assertFalse($matcher->matchNationalNumber($number, $desc, false), "{$number} should have been too long for {$this->descToString($desc)}");
        self::assertTrue($matcher->matchNationalNumber($number, $desc, true), "{$number} should have been too long for {$this->descToString($desc)}");
    }

    private function descToString(PhoneNumberDesc $desc): string
    {
        $string = 'pattern: ';
        if ($desc->hasNationalNumberPattern()) {
            $string .= $desc->getNationalNumberPattern();
        } else {
            $string .= 'none';
        }

        return $string;
    }
}

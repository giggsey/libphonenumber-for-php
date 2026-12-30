<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\Matcher;
use libphonenumber\MatcherAPIInterface;
use libphonenumber\PhoneNumberDesc;
use libphonenumber\RegexBasedMatcher;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;

use function array_fill;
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

    /**
     * @return array<string,array{string,string,bool,bool,bool}> A pattern and a subject, and whether
     *                                                           matches(), lookingAt() and find() succeed
     */
    public static function searches(): array
    {
        return [
            'the whole subject' => ['\\d+', '123', true, true, true],
            'the start' => ['\\d+', '123a', false, true, true],
            'the end' => ['\\d+', 'a123', false, false, true],
            'nowhere' => ['\\d+', 'abc', false, false, false],
            'the second alternative' => ['1|12', '12', true, true, true],
            'the end with the second alternative' => ['1|2', '32', false, false, true],
            'upper and lower case' => ['EXT', 'ext', true, true, true],
            'a slash' => ['1/2', '1/2', true, true, true],
            'other digits' => ['\\p{Nd}+', '١٢', true, true, true],
            // Malformed UTF-8 is cleaned first, and becomes "?".
            'malformed, the whole subject' => ['\\?\\d+', "\xFF12", true, true, true],
            'malformed, the start' => ['\\?\\d', "\xFF12", false, true, true],
            'malformed, the end' => ['\\d+', "\xFF12", false, false, true],
            'malformed, nowhere' => ['[a-z]', "\xFF12", false, false, false],
        ];
    }

    /**
     * The static methods give the same answer as the methods of a Matcher.
     */
    #[DataProvider('searches')]
    public function testSearchingWithAndWithoutAMatcher(string $pattern, string $subject, bool $matches, bool $lookingAt, bool $find): void
    {
        self::assertSame($matches, (new Matcher($pattern, $subject))->matches());
        self::assertSame($matches, Matcher::isMatch($pattern, $subject));

        self::assertSame($lookingAt, (new Matcher($pattern, $subject))->lookingAt());
        self::assertSame($lookingAt, Matcher::isLookingAt($pattern, $subject));
        self::assertSame($lookingAt, Matcher::createIfLookingAt($pattern, $subject) !== null);

        self::assertSame($find, (new Matcher($pattern, $subject))->find());
        self::assertSame($find, Matcher::isFound($pattern, $subject));
    }

    public function testMatcherMadeForAMatchHasItsGroups(): void
    {
        foreach (['12é34', "12\xFF34"] as $subject) {
            $matcher = Matcher::createIfLookingAt('(\\d)(\\d)', $subject);

            self::assertNotNull($matcher);
            self::assertSame(2, $matcher->groupCount());
            self::assertSame(['12', '1', '2'], [$matcher->group(), $matcher->group(1), $matcher->group(2)]);
            self::assertSame([0, 2], [$matcher->start(), $matcher->end()]);
            self::assertSame([1, 2], [$matcher->start(2), $matcher->end(2)]);
            self::assertTrue($matcher->find(3));
            self::assertSame([3, 5], [$matcher->start(), $matcher->end()]);
        }
    }

    public function testReplace(): void
    {
        self::assertSame('2143', Matcher::replaceAllIn('(\\d)(\\d)', '1234', '$2$1'));
        self::assertSame('2143', (new Matcher('(\\d)(\\d)', '1234'))->replaceAll('$2$1'));
        self::assertSame('2134', (new Matcher('(\\d)(\\d)', '1234'))->replaceFirst('$2$1'));
        self::assertSame('1-2-3', Matcher::replaceAllIn('/', '1/2/3', '-'));
        self::assertSame('1-2/3', (new Matcher('/', '1/2/3'))->replaceFirst('-'));
        // Unlike a search, this ignores white space in the pattern, and upper and lower case differ.
        self::assertSame('-A', Matcher::replaceAllIn(' a ', 'aA', '-'));
    }

    /**
     * Making a regular expression takes longer than most searches, so the static methods and the
     * methods of a Matcher use the ones that are kept.
     */
    public function testUsesTheRegularExpressionsThatAreKept(): void
    {
        $kept = new ReflectionProperty(Matcher::class, 'regexCache');
        $before = $kept->getValue();

        try {
            $kept->setValue(null, ['matches' => ['a' => '/^b$/'], 'lookingAt' => ['a' => '/^b/'], 'find' => ['a' => '/b/'], 'replace' => ['a' => '/b/']]);

            self::assertTrue(Matcher::isMatch('a', 'b'));
            self::assertTrue((new Matcher('a', 'b'))->matches());
            self::assertTrue(Matcher::isLookingAt('a', 'bc'));
            self::assertNotNull(Matcher::createIfLookingAt('a', 'bc'));
            self::assertTrue(Matcher::isFound('a', 'cb'));
            self::assertSame('cc', Matcher::replaceAllIn('a', 'cb', 'c'));
            self::assertSame('cc', (new Matcher('a', 'cb'))->replaceFirst('c'));
        } finally {
            $kept->setValue(null, $before);
        }
    }

    /**
     * A process that makes its own patterns must not keep more and more of them.
     */
    public function testKeepsALimitedNumberOfPatterns(): void
    {
        $limit = (new ReflectionClass(Matcher::class))->getConstant('MAX_CACHED_REGEXES');
        self::assertIsInt($limit);
        $kept = new ReflectionProperty(Matcher::class, 'regexCache');
        $before = $kept->getValue();

        try {
            $kept->setValue(null, ['matches' => array_fill(0, $limit - 1, ''), 'find' => ['a' => '/(?:a)/ui']]);

            self::assertTrue(Matcher::isMatch('b', 'b'));
            self::assertCount($limit, $kept->getValue()['matches']);

            self::assertTrue(Matcher::isMatch('c', 'c'));
            // Only the ones of that kind of search go.
            self::assertSame(['c'], array_keys($kept->getValue()['matches']));
            self::assertSame(['a'], array_keys($kept->getValue()['find']));
        } finally {
            $kept->setValue(null, $before);
        }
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

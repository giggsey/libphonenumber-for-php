<?php

namespace libphonenumber\Tests\core;

use libphonenumber\Matcher;
use libphonenumber\MatcherAPIInterface;
use libphonenumber\PhoneNumberDesc;
use libphonenumber\RegexBasedMatcher;
use PHPUnit\Framework\TestCase;

class MatcherTest extends TestCase
{
    public function testRegexBasedMatcher()
    {
        $this->checkMatcherBehavesAsExpected(RegexBasedMatcher::create());
    }

    public function testFindReportsCharacterAndByteOffsets()
    {
        // é and ß are two bytes each.
        $matcher = new Matcher('\\d+', 'é1ß22');

        $this->assertTrue($matcher->find());
        $this->assertSame('1', $matcher->group());
        $this->assertSame([1, 2], [$matcher->start(), $matcher->end()]);
        $this->assertSame([2, 3], [$matcher->startByteOffset(), $matcher->endByteOffset()]);

        // A search can start at a character offset, or at a byte offset, in any order.
        $this->assertTrue($matcher->find(3));
        $this->assertSame('22', $matcher->group());
        $this->assertSame([3, 5], [$matcher->start(), $matcher->end()]);
        $this->assertSame([5, 7], [$matcher->startByteOffset(), $matcher->endByteOffset()]);
        $this->assertTrue($matcher->findFromByteOffset(2));
        $this->assertSame([1, 2], [$matcher->start(), $matcher->end()]);
        $this->assertTrue($matcher->findFromByteOffset(5));
        $this->assertSame([3, 5], [$matcher->start(), $matcher->end()]);
        $this->assertFalse($matcher->find(5));
        $this->assertFalse($matcher->find(50));
    }

    public function testGroupThatDidNotTakePartHasNoOffsets()
    {
        $matcher = new Matcher('(a)|(b)', 'éb');

        $this->assertTrue($matcher->find());
        $this->assertSame([-1, -1], [$matcher->start(1), $matcher->end(1)]);
        $this->assertSame('b', $matcher->group(2));
        $this->assertSame([1, 2], [$matcher->start(2), $matcher->end(2)]);
    }

    public function testResetStartsAgainWithTheNewSubject()
    {
        $matcher = new Matcher('\\d+', '123');
        $this->assertTrue($matcher->find());

        $matcher->reset('éé9');
        $this->assertNull($matcher->group());
        $this->assertTrue($matcher->find());
        $this->assertSame('9', $matcher->group());
        $this->assertSame([2, 3], [$matcher->start(), $matcher->end()]);
    }

    private function checkMatcherBehavesAsExpected(MatcherAPIInterface $matcher)
    {
        $desc = $this->createDesc('');

        // Test if there is no matcher data.
        $this->assertInvalid($matcher, '1', $desc);

        $desc = $this->createDesc('9\\d{2}');
        $this->assertInvalid($matcher, '91', $desc);
        $this->assertInvalid($matcher, '81', $desc);
        $this->assertMatched($matcher, '911', $desc);
        $this->assertInvalid($matcher, '811', $desc);
        $this->assertTooLong($matcher, '9111', $desc);
        $this->assertInvalid($matcher, '8111', $desc);

        $desc = $this->createDesc('\\d{1,2}');
        $this->assertMatched($matcher, '2', $desc);
        $this->assertMatched($matcher, '20', $desc);

        $desc = $this->createDesc('20?');
        $this->assertMatched($matcher, '2', $desc);
        $this->assertMatched($matcher, '20', $desc);

        $desc = $this->createDesc('2|20');
        $this->assertMatched($matcher, '2', $desc);
        // Subtle case where lookingAt() and matches() result in different ends().
        $this->assertMatched($matcher, '20', $desc);
    }

    /**
     * Helper method to set national number fields in the PhoneNumberDesc proto. Empty fields won't be
     * set.
     *
     * @param string $nationalNumberPattern
     * @return PhoneNumberDesc
     */
    private function createDesc($nationalNumberPattern)
    {
        $desc = new PhoneNumberDesc();
        if (\strlen($nationalNumberPattern) > 0) {
            $desc->setNationalNumberPattern($nationalNumberPattern);
        }

        return $desc;
    }

    private function assertMatched(MatcherAPIInterface $matcher, $number, PhoneNumberDesc $desc)
    {
        $this->assertTrue($matcher->matchNationalNumber($number, $desc, false), "{$number} should have matched {$this->descToString($desc)}");
        $this->assertTrue($matcher->matchNationalNumber($number, $desc, true), "{$number} should have matched {$this->descToString($desc)}");
    }

    private function assertInvalid(MatcherAPIInterface $matcher, $number, PhoneNumberDesc $desc)
    {
        $this->assertFalse($matcher->matchNationalNumber($number, $desc, false), "{$number} should not have matched {$this->descToString($desc)}");
        $this->assertFalse($matcher->matchNationalNumber($number, $desc, true), "{$number} should  not have matched {$this->descToString($desc)}");
    }

    private function assertTooLong(MatcherAPIInterface $matcher, $number, PhoneNumberDesc $desc)
    {
        $this->assertFalse($matcher->matchNationalNumber($number, $desc, false), "{$number} should have been too long for {$this->descToString($desc)}");
        $this->assertTrue($matcher->matchNationalNumber($number, $desc, true), "{$number} should have been too long for {$this->descToString($desc)}");
    }

    private function descToString(PhoneNumberDesc $desc)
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

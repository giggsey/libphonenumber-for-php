<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\Leniency;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\TestCase;

use function iterator_to_array;

/**
 * Each foreach over the result of findNumbers() must give the same matches.
 */
class MatcherIteratedTwiceTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    public function testMaxTriesIsResetByRewind(): void
    {
        $matcher = $this->phoneUtil->findNumbers('call 12345 or 650 253 0000', 'US', Leniency::VALID(), 2);

        self::assertCount(1, iterator_to_array($matcher, false));
        self::assertCount(1, iterator_to_array($matcher, false));
        self::assertCount(1, iterator_to_array($matcher, false));
    }

    public function testCurrentBeforeIteration(): void
    {
        self::assertNull($this->phoneUtil->findNumbers('650 253 0000', 'US')->current());
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use InvalidArgumentException;
use libphonenumber\Leniency;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberMatcher;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use ReflectionProperty;

use function array_map;
use function iterator_to_array;

/**
 * Some regular expressions are built once in each process, by the first call that needs them. These
 * tests build them again, so that they check the result whatever ran before.
 */
class PatternsBuiltOnceTest extends TestCase
{
    private PhoneNumberUtil $phoneUtil;

    protected function setUp(): void
    {
        PhoneNumberUtil::resetInstance();
        $this->phoneUtil = PhoneNumberUtil::getInstance();
    }

    public function testPhoneContextPatterns(): void
    {
        (new ReflectionMethod(PhoneNumberUtil::class, 'initRFC3966Patterns'))->invoke(null);

        $valid = [
            'example.com', 'EXAMPLE.COM', 'a', 'a.', 'a1', 'a-b', 'a--b', 'a1-b2-3c', 'a.b.c', '1.a',
            '1-2.a', '1a--2b.c3-d4.', '+1', '+1-650', '+(1).650-', '+-1', '+١٢',
        ];
        foreach ($valid as $context) {
            self::assertTrue($this->isPhoneContextValid($context), $context);
        }

        $invalid = [
            '1', '64', 'a.1', 'a.1b', '-a', 'a-', '-a.b', 'a-.b', 'a.-b', '.a', 'a..b', 'a.b..', 'a_b',
            'a b', 'a.b_', '+', '+-', '+a', '+1a', '1+2', '+1 2', '++1',
        ];
        foreach ($invalid as $context) {
            self::assertFalse($this->isPhoneContextValid($context), $context);
        }
    }

    private function isPhoneContextValid(string $context): bool
    {
        try {
            $this->phoneUtil->parse('tel:6502530000;phone-context=' . $context, 'US');
        } catch (NumberParseException $e) {
            // A calling code that does not exist is a different error
            return $e->getErrorType() !== NumberParseException::NOT_A_NUMBER;
        }

        return true;
    }

    public function testPhoneNumberMatcherPatterns(): void
    {
        $this->findNumbers('');
        (new ReflectionProperty(PhoneNumberMatcher::class, 'initialized'))->setValue(null, false);

        $found = [
            '(650) 253 0000' => ['(650) 253 0000'],
            '+1 (650) 253-0000' => ['+1 (650) 253-0000'],
            '（650） 253 0000' => ['（650） 253 0000'],
            '[650] 253 0000' => ['[650] 253 0000'],
            '(650 253 0000' => ['(650 253 0000'],
            '650) 253 0000' => ['650) 253 0000'],
            '6 5 0 2 5 3 0 0 0 0' => ['6 5 0 2 5 3 0 0 0 0'],
            '650 -- 253 0000' => ['650 -- 253 0000'],
            '650 --- 253 0000' => [],
            '(+1) 650 253 0000' => ['(+1) 650 253 0000'],
            '650 253 0000 ext. 12' => ['650 253 0000 ext. 12'],
            '650 (253 (0000' => [],
        ];
        foreach ($found as $text => $numbers) {
            self::assertSame($numbers, $this->findNumbers($text), $text);
        }

        $brackets = (new ReflectionProperty(PhoneNumberMatcher::class, 'matchingBrackets'))->getValue();
        $matches = [
            '1' => true, '(1' => true, '1)2' => true, '(1)2' => true, '1(2)3' => true, '（1］2' => true,
            '1(2)(3)(4)5' => true, '1(2)(3)(4)(5)6' => false,
            '1(2' => false, '(1(2)3' => true, '1(2)3)' => false, '((1)2' => false, '()1' => false, '' => false,
        ];
        foreach ($matches as $candidate => $expected) {
            self::assertSame($expected, preg_match('/^(?:' . $brackets . ')$/uD', (string) $candidate) === 1, (string) $candidate);
        }
    }

    /**
     * @return string[]
     */
    private function findNumbers(string $text): array
    {
        return array_map(
            static fn($match) => $match->rawString(),
            iterator_to_array($this->phoneUtil->findNumbers($text, 'US', Leniency::VALID()), false)
        );
    }

    /**
     * @return array<string, array{int, int, ?string}>
     */
    public static function limits(): array
    {
        return [
            'range' => [0, 3, '{0,3}'],
            'one value' => [2, 2, '{2,2}'],
            'lower limit below zero' => [-1, 2, null],
            'upper limit of zero' => [0, 0, null],
            'upper limit below the lower limit' => [3, 2, null],
        ];
    }

    #[DataProvider('limits')]
    public function testLimit(int $lower, int $upper, ?string $expected): void
    {
        if ($expected === null) {
            $this->expectException(InvalidArgumentException::class);
        }

        self::assertSame($expected, (new ReflectionMethod(PhoneNumberMatcher::class, 'limit'))->invoke(null, $lower, $upper));
    }
}

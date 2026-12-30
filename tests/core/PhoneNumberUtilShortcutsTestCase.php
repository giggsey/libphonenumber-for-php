<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberType;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PhoneNumberUtil gets some results by a shorter route than the Java version: one search instead
 * of one for each number type or format, and less work for a number that is written with only
 * digits and common punctuation. A subclass does not take these shortcuts. This checks that the
 * two give the same results, for the example numbers of a region and for numbers close to them.
 */
abstract class PhoneNumberUtilShortcutsTestCase extends TestCase
{
    protected static PhoneNumberUtil $phoneUtil;
    protected static PhoneNumberUtil $withoutShortcuts;

    public static function setUpBeforeClass(): void
    {
        PhoneNumberUtil::resetInstance();
        self::$phoneUtil = PhoneNumberUtil::getInstance();
        PhoneNumberUtilWithoutShortcuts::resetInstance();
        self::$withoutShortcuts = PhoneNumberUtilWithoutShortcuts::getInstance();
    }

    public static function tearDownAfterClass(): void
    {
        PhoneNumberUtilWithoutShortcuts::resetInstance();
    }

    /**
     * @return array<string,array{string}>
     */
    abstract public static function regions(): array;

    #[DataProvider('regions')]
    public function testNumbersGiveTheSameResults(string $regionCode): void
    {
        $count = 0;
        foreach ($this->numbersFor($regionCode, PhoneNumberType::cases()) as $number) {
            foreach ($this->nearbyNumbers($number) as $nearbyNumber) {
                $this->assertSameResults($nearbyNumber);
                $count++;
            }
        }

        self::assertGreaterThan(0, $count);
    }

    #[DataProvider('regions')]
    public function testWrittenNumbersParseTheSame(string $regionCode): void
    {
        $defaultRegion = $regionCode === PhoneNumberUtil::REGION_CODE_FOR_NON_GEO_ENTITY ? null : $regionCode;
        $count = 0;
        // How a number is parsed depends on the region much more than on the type of the number.
        foreach ($this->numbersFor($regionCode, [PhoneNumberType::FIXED_LINE, PhoneNumberType::MOBILE]) as $number) {
            foreach ($this->waysToWrite($number) as $written) {
                $this->assertParsesTheSame($written, $defaultRegion, true);
                $this->assertParsesTheSame($written, $defaultRegion, false);
                // From another region, and with a region that is not one.
                $this->assertParsesTheSame($written, 'US', false);
                $this->assertParsesTheSame($written, 'ZZ', true);
                $count++;
            }
        }

        self::assertGreaterThan(0, $count);
    }

    /**
     * @param PhoneNumberType[] $types
     * @return PhoneNumber[] The example numbers of the region: one of each type, and an invalid one
     */
    private function numbersFor(string $regionCode, array $types): array
    {
        $numbers = [];
        if ($regionCode === PhoneNumberUtil::REGION_CODE_FOR_NON_GEO_ENTITY) {
            foreach (self::$phoneUtil->getSupportedGlobalNetworkCallingCodes() as $countryCallingCode) {
                $numbers[] = self::$phoneUtil->getExampleNumberForNonGeoEntity($countryCallingCode);
            }
        } else {
            foreach ($types as $type) {
                $numbers[] = self::$phoneUtil->getExampleNumberForType($regionCode, $type);
            }
            $numbers[] = self::$phoneUtil->getInvalidExampleNumber($regionCode);
        }

        return array_values(array_filter($numbers));
    }

    /**
     * @return PhoneNumber[] The number itself, and numbers that differ from it by a digit
     */
    private function nearbyNumbers(PhoneNumber $number): array
    {
        $nationalNumber = (string) $number->getNationalNumber();
        $numbers = [$number];
        foreach ([
            substr($nationalNumber, 0, -1),
            $nationalNumber . '7',
            '9' . substr($nationalNumber, 1),
        ] as $otherNationalNumber) {
            if ($otherNationalNumber !== '') {
                $other = clone $number;
                $numbers[] = $other->setNationalNumber($otherNationalNumber);
            }
        }

        return $numbers;
    }

    /**
     * @return string[]
     */
    private function waysToWrite(PhoneNumber $number): array
    {
        $national = self::$withoutShortcuts->format($number, PhoneNumberFormat::NATIONAL);
        $international = self::$withoutShortcuts->format($number, PhoneNumberFormat::INTERNATIONAL);
        $e164 = self::$withoutShortcuts->format($number, PhoneNumberFormat::E164);
        $digits = (string) preg_replace('/\D/', '', $national);

        return [
            $national,
            $international,
            $e164,
            $digits,
            // The country calling code without a plus sign, and after an international prefix.
            substr($e164, 1),
            '00' . substr($e164, 1),
            // White space around the number.
            ' ' . $national . '  ',
            "\t" . $international . "\n",
            // Punctuation around the number, an extension, a digit less and a digit more.
            '(' . $national . ').',
            $international . ' ext. 12',
            substr($national, 0, -1),
            '+' . $international . '0',
        ];
    }

    private function assertSameResults(PhoneNumber $number): void
    {
        $description = (string) $number;
        $calls = [
            'getNumberType' => static fn(PhoneNumberUtil $util) => $util->getNumberType($number),
            'isValidNumber' => static fn(PhoneNumberUtil $util) => $util->isValidNumber($number),
            'getRegionCodeForNumber' => static fn(PhoneNumberUtil $util) => $util->getRegionCodeForNumber($number),
            'isPossibleNumberWithReason' => static fn(PhoneNumberUtil $util) => $util->isPossibleNumberWithReason($number),
            'formatInOriginalFormat' => static fn(PhoneNumberUtil $util) => $util->formatInOriginalFormat($number, 'US'),
        ];
        foreach (PhoneNumberFormat::cases() as $format) {
            $calls['format ' . $format->name] = static fn(PhoneNumberUtil $util) => $util->format($number, $format);
        }

        foreach ($calls as $name => $call) {
            $expected = $call(self::$withoutShortcuts);
            // Some shortcuts are only taken once the same thing has been asked for a few times.
            for ($time = 1; $time <= 3; $time++) {
                self::assertSame($expected, $call(self::$phoneUtil), $name . ' of ' . $description);
            }
        }

        foreach ([PhoneNumberType::FIXED_LINE, PhoneNumberType::MOBILE, PhoneNumberType::FIXED_LINE_OR_MOBILE, PhoneNumberType::TOLL_FREE, PhoneNumberType::VOICEMAIL] as $type) {
            self::assertSame(
                self::$withoutShortcuts->isPossibleNumberForTypeWithReason($number, $type),
                self::$phoneUtil->isPossibleNumberForTypeWithReason($number, $type),
                'isPossibleNumberForTypeWithReason ' . $type->name . ' of ' . $description
            );
        }
    }

    private function assertParsesTheSame(string $written, ?string $defaultRegion, bool $keepRawInput): void
    {
        $description = '"' . $written . '" with region ' . ($defaultRegion ?? 'null');

        self::assertSame(
            $this->parseResult(self::$withoutShortcuts, $written, $defaultRegion, $keepRawInput),
            $this->parseResult(self::$phoneUtil, $written, $defaultRegion, $keepRawInput),
            'parse() of ' . $description
        );

        if ($keepRawInput) {
            return;
        }

        self::assertSame(
            PhoneNumberUtilWithoutShortcuts::isViablePhoneNumber($written),
            PhoneNumberUtil::isViablePhoneNumber($written),
            'isViablePhoneNumber() of ' . $description
        );
        self::assertSame(
            PhoneNumberUtilWithoutShortcuts::extractPossibleNumber($written),
            PhoneNumberUtil::extractPossibleNumber($written),
            'extractPossibleNumber() of ' . $description
        );
        self::assertSame(
            PhoneNumberUtilWithoutShortcuts::normalize($written),
            PhoneNumberUtil::normalize($written),
            'normalize() of ' . $description
        );
    }

    /**
     * Every field of the parsed number, or what the exception says when the number is rejected.
     */
    private function parseResult(PhoneNumberUtil $util, string $written, ?string $defaultRegion, bool $keepRawInput): string
    {
        try {
            $number = $util->parse($written, $defaultRegion, null, $keepRawInput);
        } catch (NumberParseException $e) {
            return $e->getErrorType() . ': ' . $e->getMessage();
        }

        return $number . ' Raw Input: ' . var_export($number->getRawInput(), true);
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\buildtools;

use libphonenumber\buildtools\Builders\PhoneMetadataBuilder;
use libphonenumber\data\PhoneNumberMetadata_GB;
use libphonenumber\PhoneMetadata;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

/**
 * The metadata classes hold values that the build works out from the rest of their data: the
 * regular expressions that find the type of a number and the format for a number with one search,
 * and each national format with its national prefix formatting rule applied. This checks that the
 * values in every metadata class are the ones that the build makes from the data beside them, so
 * that neither a change to the build nor a change to one file can leave them behind.
 */
class MetadataLookupsTest extends TestCase
{
    /**
     * The getter of each description, by the constant that holds its data.
     */
    private const DESCRIPTIONS = [
        'GENERAL_DESC' => 'getGeneralDesc',
        'FIXED_LINE' => 'getFixedLine',
        'MOBILE' => 'getMobile',
        'TOLL_FREE' => 'getTollFree',
        'PREMIUM_RATE' => 'getPremiumRate',
        'SHARED_COST' => 'getSharedCost',
        'PERSONAL_NUMBER' => 'getPersonalNumber',
        'VOIP' => 'getVoip',
        'PAGER' => 'getPager',
        'UAN' => 'getUan',
        'EMERGENCY' => 'getEmergency',
        'VOICEMAIL' => 'getVoicemail',
        'SHORT_CODE' => 'getShortCode',
        'STANDARD_RATE' => 'getStandardRate',
        'CARRIER_SPECIFIC' => 'getCarrierSpecific',
        'SMS_SERVICES' => 'getSmsServices',
        'NO_INTERNATIONAL_DIALLING' => 'getNoInternationalDialling',
    ];

    /**
     * The metadata that PhoneNumberUtil reads, which is written with the lookups.
     *
     * @return array<string,array{class-string<PhoneMetadata>}>
     */
    public static function metadataClasses(): array
    {
        return self::classesIn([
            'libphonenumber\\data\\' => __DIR__ . '/../../src/data/PhoneNumberMetadata_*.php',
            'libphonenumber\\Tests\\core\\data\\' => __DIR__ . '/../core/data/PhoneNumberMetadataForTesting_*.php',
        ]);
    }

    /**
     * @return array<string,array{class-string<PhoneMetadata>}>
     */
    public static function allMetadataClasses(): array
    {
        return self::metadataClasses() + self::classesIn([
            'libphonenumber\\data\\' => __DIR__ . '/../../src/data/{ShortNumberMetadata,PhoneNumberAlternateFormats}_*.php',
        ]);
    }

    /**
     * @param array<string,string> $directories
     * @return array<string,array{class-string<PhoneMetadata>}>
     */
    private static function classesIn(array $directories): array
    {
        $classes = [];
        foreach ($directories as $namespace => $pattern) {
            $files = glob($pattern, GLOB_BRACE);
            self::assertNotFalse($files);
            foreach ($files as $file) {
                $className = basename($file, '.php');
                /** @var class-string<PhoneMetadata> $class */
                $class = $namespace . $className;
                $classes[$className] = [$class];
            }
        }

        return $classes;
    }

    public function testEveryMetadataClassIsChecked(): void
    {
        self::assertGreaterThan(250, count(self::metadataClasses()));
        self::assertGreaterThan(450, count(self::allMetadataClasses()));
    }

    /**
     * A metadata class holds the data of its descriptions and formats in constants. This checks
     * that the objects made from them give back the data that the build writes.
     *
     * @param class-string<PhoneMetadata> $class
     */
    #[DataProvider('allMetadataClasses')]
    public function testDescriptionsAndFormatsAreWhatTheBuildWrites(string $class): void
    {
        $metadata = new $class();
        $constants = (new ReflectionClass($class))->getConstants();

        foreach (self::DESCRIPTIONS as $constant => $getter) {
            $description = (new ReflectionMethod($metadata, $getter))->invoke($metadata);

            self::assertSame(
                $constants[$constant],
                $description === null ? null : PhoneMetadataBuilder::descData($description),
                $constant
            );
        }

        foreach (['NUMBER_FORMAT' => $metadata->numberFormats(), 'INTL_NUMBER_FORMAT' => $metadata->intlNumberFormats()] as $constant => $formats) {
            self::assertSame(array_keys($constants[$constant]), array_keys($formats));
            foreach ($formats as $index => $format) {
                // Without the national format, which is one of the lookups.
                self::assertSame(
                    array_slice($constants[$constant][$index], 0, 6),
                    PhoneMetadataBuilder::numberFormatData($format, false),
                    $constant
                );
            }
        }
    }

    /**
     * @param class-string<PhoneMetadata> $class
     */
    #[DataProvider('metadataClasses')]
    public function testLookupsAreWhatTheBuildMakes(string $class): void
    {
        $metadata = new $class();

        self::assertSame(
            PhoneMetadataBuilder::combineNumberTypePatterns($metadata),
            $metadata->getNumberTypePatterns(),
            'NUMBER_TYPE_PATTERNS is not what the build makes from the descriptions'
        );

        foreach ([false, true] as $international) {
            $formats = $international ? $metadata->intlNumberFormats() : $metadata->numberFormats();
            [$formatChoice, $formatData] = $metadata->getNumberFormatChoice($international);

            self::assertSame(
                PhoneMetadataBuilder::combineFormatPatterns($formats),
                $formatChoice,
                ($international ? 'INTL_' : '') . 'NUMBER_FORMAT_CHOICE is not what the build makes from the formats'
            );

            self::assertSame(array_keys($formats), array_keys($formatData));
            foreach ($formats as $index => $format) {
                // For a national format this has the format with its national prefix formatting
                // rule applied.
                self::assertSame(PhoneMetadataBuilder::numberFormatData($format, !$international), $formatData[$index]);
            }
        }
    }

    /**
     * Each regular expression has to compile, and a number of another length has none.
     *
     * @param class-string<PhoneMetadata> $class
     */
    #[DataProvider('metadataClasses')]
    public function testLookupsCompile(string $class): void
    {
        $metadata = new $class();

        $numberTypePatterns = $metadata->getNumberTypePatterns();
        if ($numberTypePatterns !== null) {
            $possibleLengths = $metadata->getGeneralDesc()?->getPossibleLength() ?? [];
            foreach ($numberTypePatterns as $length => $pattern) {
                self::assertContains($length, $possibleLengths);
                self::assertNotFalse(@preg_match($pattern, str_repeat('1', $length)), $pattern);
            }
        }

        foreach ([false, true] as $international) {
            [$formatChoice] = $metadata->getNumberFormatChoice($international);
            if ($formatChoice !== null) {
                self::assertNotFalse(@preg_match($formatChoice, '123456789'), $formatChoice);
            }
        }

        // A class without lookups, or without data for them, is fine too.
        $this->addToAssertionCount(1);
    }

    /**
     * The search for the format of a number returns the groups of the format that it found, and
     * no empty ones for the formats before it, which every search would have to fill in.
     *
     * @param class-string<PhoneMetadata> $class
     */
    #[DataProvider('metadataClasses')]
    public function testFormatSearchReturnsOnlyTheGroupsOfTheFormatItFound(string $class): void
    {
        $metadata = new $class();

        $descriptions = [
            $metadata->getFixedLine(),
            $metadata->getMobile(),
            $metadata->getTollFree(),
            $metadata->getPremiumRate(),
            $metadata->getSharedCost(),
            $metadata->getPersonalNumber(),
            $metadata->getVoip(),
            $metadata->getPager(),
            $metadata->getUan(),
            $metadata->getVoicemail(),
            $metadata->getNoInternationalDialling(),
        ];
        $numbers = [];
        foreach ($descriptions as $description) {
            if ($description !== null && $description->hasExampleNumber()) {
                $numbers[$description->getExampleNumber()] = true;
            }
        }

        foreach ([false, true] as $international) {
            [$formatChoice] = $metadata->getNumberFormatChoice($international);
            if ($formatChoice === null) {
                continue;
            }
            $formats = $international ? $metadata->intlNumberFormats() : $metadata->numberFormats();

            foreach (array_keys($numbers) as $number) {
                $number = (string) $number;
                if (preg_match($formatChoice, $number, $found) !== 1) {
                    continue;
                }

                self::assertArrayHasKey('MARK', $found);
                $format = $formats[(int) $found['MARK']];
                unset($found['MARK']);

                self::assertSame(1, preg_match('/^(?:' . $format->getPattern() . ')$/', $number, $groups));
                self::assertSame($groups, $found, $number . ' with ' . $formatChoice);
            }
        }

        // A class without formats, or without an example number that has one, is fine too.
        $this->addToAssertionCount(1);
    }

    public function testFormatSearchOfALaterFormat(): void
    {
        $formatChoice = (new PhoneNumberMetadata_GB())->getNumberFormatChoice(false)[0];

        self::assertNotNull($formatChoice);
        // The sixth format, after five with two or three groups each.
        self::assertSame(1, preg_match($formatChoice, '2070313000', $found));
        self::assertSame(['2070313000', '20', '7031', '3000', 'MARK' => '5'], $found);
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\CountryCodeToRegionCodeMap;
use libphonenumber\MultiFileMetadataSourceImpl;
use libphonenumber\NumberFormat;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberType;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;

/**
 * Checks when the shortcuts are taken, and compares them for a few regions.
 * PhoneNumberUtilShortcutsInEveryRegionTest compares them for all.
 */
class PhoneNumberUtilShortcutsTest extends PhoneNumberUtilShortcutsTestCase
{
    /**
     * @return array<string,array{string}>
     */
    public static function regions(): array
    {
        return [
            // Shares its calling code, and has national prefixes with and without a carrier code.
            'GB' => ['GB'],
            'US' => ['US'],
            // Found by its leading digits.
            'BS' => ['BS'],
            // National prefixes that are transformed, or have a carrier code.
            'AR' => ['AR'],
            'BR' => ['BR'],
            // Numbers with a leading zero.
            'IT' => ['IT'],
            // The national prefix is the start of a valid number too.
            'KZ' => ['KZ'],
            // The non-geographical entities.
            '001' => ['001'],
        ];
    }

    public function testTheSubclassTakesNoShortcuts(): void
    {
        self::assertSame(PhoneNumberUtil::class, self::$phoneUtil::class);
        self::assertSame(PhoneNumberUtilWithoutShortcuts::class, self::$withoutShortcuts::class);
    }

    /**
     * PhoneNumberUtil starts with its patterns for extensions and for viable numbers ready made:
     * they are the values that their static properties start with. A subclass builds them, with the
     * same steps as the Java version.
     */
    public function testReadyMadePatternsAreWhatASubclassBuilds(): void
    {
        $class = new ReflectionClass(PhoneNumberUtil::class);
        $createExtnPattern = new ReflectionMethod(PhoneNumberUtilWithoutShortcuts::class, 'createExtnPattern');

        self::assertSame($createExtnPattern->invoke(null, true), $class->getConstant('PREBUILT_EXTN_PATTERNS_FOR_PARSING'));
        self::assertSame($createExtnPattern->invoke(null, false), $class->getConstant('PREBUILT_EXTN_PATTERNS_FOR_MATCHING'));

        $patterns = [
            'EXTN_PATTERNS_FOR_PARSING',
            'EXTN_PATTERNS_FOR_MATCHING',
            'MIN_LENGTH_PHONE_NUMBER_PATTERN',
            'VALID_PHONE_NUMBER',
            'VALID_PHONE_NUMBER_PATTERN',
            'EXTN_PATTERN',
        ];

        // Both classes keep the patterns in the same static properties. PhoneNumberUtil leaves them
        // as they start, and a new instance of the subclass builds them there.
        PhoneNumberUtilWithoutShortcuts::resetInstance();
        self::$withoutShortcuts = PhoneNumberUtilWithoutShortcuts::getInstance();

        foreach ($patterns as $pattern) {
            $built = $class->getStaticPropertyValue($pattern);

            self::assertSame(
                $built,
                $class->getConstant('PREBUILT_' . $pattern),
                'PhoneNumberUtil::PREBUILT_' . $pattern . ' is no longer what the class builds'
            );
            self::assertSame(
                $built,
                $class->getProperty($pattern)->getDefaultValue(),
                'PhoneNumberUtil::$' . $pattern . ' no longer starts as what the class builds'
            );
        }
    }

    /**
     * PhoneNumberUtil compares the type that a region's regular expression finds with the value of
     * PhoneNumberType::UNKNOWN, so that validating a number does not need the type itself.
     */
    public function testValueOfTheUnknownType(): void
    {
        $class = new ReflectionClass(PhoneNumberUtil::class);

        self::assertSame(PhoneNumberType::UNKNOWN->value, $class->getConstant('UNKNOWN_TYPE_VALUE'));
    }

    private static function number(string $nationalNumber): PhoneNumber
    {
        return (new PhoneNumber())->setCountryCode(44)->setNationalNumber($nationalNumber);
    }

    /**
     * @param string[] $regions The regions of calling code 44
     */
    private static function utilWithOtherLookups(array $regions = ['GB']): PhoneNumberUtil
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance(__NAMESPACE__ . '\PhoneMetadataWithOtherLookups_', [1 => ['US'], 44 => $regions]);
        PhoneNumberUtil::resetInstance();

        return $phoneUtil;
    }

    private static function subclassWithOtherLookups(): PhoneNumberUtil
    {
        PhoneNumberUtilWithoutShortcuts::resetInstance();
        $phoneUtil = PhoneNumberUtilWithoutShortcuts::getInstance(__NAMESPACE__ . '\PhoneMetadataWithOtherLookups_', [1 => ['US'], 44 => ['GB']]);
        PhoneNumberUtilWithoutShortcuts::resetInstance();

        return $phoneUtil;
    }

    public function testTypeComesFromTheLookup(): void
    {
        $phoneUtil = self::utilWithOtherLookups();
        $subclass = self::subclassWithOtherLookups();

        foreach ([
            '2012345678' => [PhoneNumberType::MOBILE, PhoneNumberType::FIXED_LINE],
            '3012345678' => [PhoneNumberType::TOLL_FREE, PhoneNumberType::UNKNOWN],
            '7012345678' => [PhoneNumberType::UNKNOWN, PhoneNumberType::MOBILE],
            // The lookup has nothing for numbers of this length.
            '20123456' => [PhoneNumberType::UNKNOWN, PhoneNumberType::UNKNOWN],
        ] as $nationalNumber => [$fromTheLookup, $fromTheDescriptions]) {
            $number = self::number((string) $nationalNumber);
            $description = 'number ' . $nationalNumber;

            self::assertSame($fromTheLookup, $phoneUtil->getNumberType($number), $description);
            self::assertSame($fromTheLookup !== PhoneNumberType::UNKNOWN, $phoneUtil->isValidNumber($number), $description);
            self::assertSame($fromTheLookup !== PhoneNumberType::UNKNOWN, $phoneUtil->isValidNumberForRegion($number, 'GB'), $description);

            self::assertSame($fromTheDescriptions, $subclass->getNumberType($number), $description);
            self::assertSame($fromTheDescriptions !== PhoneNumberType::UNKNOWN, $subclass->isValidNumber($number), $description);
            self::assertSame($fromTheDescriptions !== PhoneNumberType::UNKNOWN, $subclass->isValidNumberForRegion($number, 'GB'), $description);
        }
    }

    /**
     * The lookups are only for ASCII digits.
     */
    public function testTypeOfOtherDigitsComesFromTheDescriptions(): void
    {
        $phoneUtil = self::utilWithOtherLookups();

        self::assertSame(PhoneNumberType::FIXED_LINE, $phoneUtil->getNumberType(self::number('2０１２３４５６７８')));
        self::assertTrue($phoneUtil->isValidNumber(self::number('7０１２３４５６７８')));
        self::assertTrue($phoneUtil->isValidNumberForRegion(self::number('7０１２３４５６７８'), 'GB'));
        self::assertFalse($phoneUtil->isValidNumber(self::number('3０１２３４５６７８')));
        self::assertFalse($phoneUtil->isValidNumberForRegion(self::number('3０１２３４５６７８'), 'GB'));
    }

    /**
     * @return array<string,array{string,bool}>
     */
    public static function digitsAndOtherStrings(): array
    {
        return [
            'digits' => ['0123456789', true],
            'one digit' => ['7', true],
            'nothing' => ['', false],
            'a letter at the end' => ['123a', false],
            'a letter at the start' => ['a123', false],
            'a space' => ['12 34', false],
            'a line break at the end' => ["1234\n", false],
            'a plus sign' => ['+1234', false],
            'a decimal point' => ['12.34', false],
            'full-width digits' => ['１２３４', false],
            'Arabic-Indic digits' => ['٣٤٥', false],
        ];
    }

    /**
     * The shortcuts ask one method whether a number has only ASCII digits. It calls ctype_digit()
     * where PHP has it, and a second method that has to answer the same on a PHP without the
     * ctype extension.
     */
    #[DataProvider('digitsAndOtherStrings')]
    public function testDigitsCheckWithAndWithoutCtype(string $string, bool $expected): void
    {
        $hasOnlyAsciiDigits = new ReflectionMethod(PhoneNumberUtil::class, 'hasOnlyAsciiDigits');
        $withoutCtype = new ReflectionMethod(PhoneNumberUtil::class, 'hasOnlyAsciiDigitsWithoutCtype');

        self::assertSame($expected, $hasOnlyAsciiDigits->invoke(null, $string));
        self::assertSame($expected, $withoutCtype->invoke(null, $string));
        if (function_exists('ctype_digit')) {
            self::assertSame($expected, ctype_digit($string));
        }
    }

    /**
     * With more than one region for a calling code, a number belongs to the first where it has a type.
     */
    public function testRegionComesFromTheLookup(): void
    {
        $phoneUtil = self::utilWithOtherLookups(['GB', 'GB']);

        self::assertSame('GB', $phoneUtil->getRegionCodeForNumber(self::number('3012345678')));
        self::assertNull($phoneUtil->getRegionCodeForNumber(self::number('7012345678')));
        self::assertTrue($phoneUtil->isValidNumber(self::number('3012345678')));
        self::assertFalse($phoneUtil->isValidNumber(self::number('7012345678')));

        self::assertSame('GB', $phoneUtil->getRegionCodeForNumber(self::number('7０１２３４５６７８')));
        self::assertNull($phoneUtil->getRegionCodeForNumber(self::number('3０１２３４５６７８')));
    }

    /**
     * @return array<string,array{string,PhoneNumberFormat,?string,string,string}>
     */
    public static function formats(): array
    {
        return [
            // The lookup has the national format with the national prefix already in it.
            'national' => ['2012345678', PhoneNumberFormat::NATIONAL, null, '[020] 1234 5678', '020123 45678'],
            'national, empty carrier code' => ['2012345678', PhoneNumberFormat::NATIONAL, '', '[020] 1234 5678', '020123 45678'],
            'national, carrier code' => ['2012345678', PhoneNumberFormat::NATIONAL, '15', '020 1234 5678', '020123 45678'],
            'national, first format' => ['7012345678', PhoneNumberFormat::NATIONAL, null, '[070123] 45678', '070123 45678'],
            'national, no format' => ['3012345678', PhoneNumberFormat::NATIONAL, null, '3012345678', '030123 45678'],
            'international' => ['2012345678', PhoneNumberFormat::INTERNATIONAL, null, '+44 2 012345678', '+44 201 2345678'],
            'international, no format' => ['3012345678', PhoneNumberFormat::INTERNATIONAL, null, '+44 3012345678', '+44 301 2345678'],
            'RFC 3966' => ['2012345678', PhoneNumberFormat::RFC3966, null, 'tel:+44-2-012345678', 'tel:+44-201-2345678'],
        ];
    }

    #[DataProvider('formats')]
    public function testFormatComesFromTheLookup(
        string $nationalNumber,
        PhoneNumberFormat $format,
        ?string $carrierCode,
        string $fromTheLookup,
        string $oneAtATime,
    ): void {
        $number = self::number($nationalNumber);

        foreach ([[self::utilWithOtherLookups(), $fromTheLookup], [self::subclassWithOtherLookups(), $oneAtATime]] as [$phoneUtil, $expected]) {
            self::assertSame(
                $expected,
                $carrierCode === null
                    ? $phoneUtil->format($number, $format)
                    : $phoneUtil->formatNationalNumberWithCarrierCode($number, $carrierCode)
            );
        }
    }

    /**
     * Some methods only need to know which format a number has.
     */
    public function testChosenFormatComesFromTheLookup(): void
    {
        $formattingPattern = new ReflectionMethod(PhoneNumberUtil::class, 'getFormattingPatternForNumber');

        $phoneUtil = self::utilWithOtherLookups();
        $formats = $phoneUtil->getMetadataForRegion('GB')?->numberFormats();
        self::assertNotNull($formats);
        self::assertSame($formats[1], $formattingPattern->invoke($phoneUtil, self::number('2012345678')));
        self::assertSame($formats[0], $formattingPattern->invoke($phoneUtil, self::number('7012345678')));
        self::assertNull($formattingPattern->invoke($phoneUtil, self::number('3012345678')));
        // The lookup is only for ASCII digits.
        self::assertSame($formats[0], $formattingPattern->invoke($phoneUtil, self::number('2０１２３４５６７８')));

        $subclass = self::subclassWithOtherLookups();
        $formats = $subclass->getMetadataForRegion('GB')?->numberFormats();
        self::assertNotNull($formats);
        self::assertSame($formats[0], $formattingPattern->invoke($subclass, self::number('2012345678')));
        self::assertSame($formats[0], $formattingPattern->invoke($subclass, self::number('3012345678')));
    }

    /**
     * Metadata without lookups gives its results the long way.
     */
    public function testMetadataInTheOldFormat(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance(__NAMESPACE__ . '\PhoneMetadataInTheOldFormat_', [1 => ['US'], 44 => ['GB']]);
        PhoneNumberUtil::resetInstance();

        $number = $phoneUtil->parse('020 1234 5678', 'GB');
        self::assertEquals(self::number('2012345678'), $number);
        self::assertSame(PhoneNumberType::FIXED_LINE, $phoneUtil->getNumberType($number));
        self::assertTrue($phoneUtil->isValidNumber($number));
        self::assertSame('(020) 1234 5678', $phoneUtil->format($number, PhoneNumberFormat::NATIONAL));
        self::assertSame('+44 20 1234 5678', $phoneUtil->format($number, PhoneNumberFormat::INTERNATIONAL));
        self::assertSame('(020) 1234 5678', $phoneUtil->formatInOriginalFormat($phoneUtil->parseAndKeepRawInput('020 12345678', 'GB'), 'GB'));

        $number = $phoneUtil->parse('+44 7012 345678');
        self::assertSame(PhoneNumberType::MOBILE, $phoneUtil->getNumberType($number));
        self::assertSame('07012 345678', $phoneUtil->format($number, PhoneNumberFormat::NATIONAL));

        self::assertFalse($phoneUtil->isValidNumber(self::number('3012345678')));
        self::assertSame(PhoneNumberType::UNKNOWN, $phoneUtil->getNumberType(self::number('3012345678')));
        self::assertSame('3012345678', $phoneUtil->format(self::number('3012345678'), PhoneNumberFormat::NATIONAL));
    }

    /**
     * Only for calling codes with leading digits in the metadata: a number of the Bahamas is found
     * without loading the regions before it that have leading digits too.
     */
    public function testFindingTheRegionLoadsOnlyTheMetadataItNeeds(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();
        PhoneNumberUtil::resetInstance();

        self::assertSame('BS', $phoneUtil->getRegionCodeForNumber((new PhoneNumber())->setCountryCode(1)->setNationalNumber('2423456789')));

        $source = (new ReflectionProperty(PhoneNumberUtil::class, 'metadataSource'))->getValue($phoneUtil);
        self::assertInstanceOf(MultiFileMetadataSourceImpl::class, $source);
        $loaded = (new ReflectionProperty(MultiFileMetadataSourceImpl::class, 'regionToMetadataMap'))->getValue($source);
        self::assertIsArray($loaded);
        self::assertSame(['US'], array_keys($loaded));
    }

    /**
     * @return array<string,array{int,string,?string}> A country calling code, a national number
     *                                                 and the region of the number
     */
    public static function numbersOfSharedCallingCodes(): array
    {
        return [
            'first region, which has no leading digits' => [1, '6502530000', 'US'],
            'leading digits that are only digits' => [1, '2423456789', 'BS'],
            'second region without leading digits' => [1, '6045550123', 'CA'],
            'leading digits with alternatives, the first' => [1, '8002345678', 'US'],
            'leading digits with alternatives' => [1, '8092345678', 'DO'],
            'leading digits with alternatives, the last' => [1, '8765230123', 'JM'],
            'the last region' => [1, '3406421234', 'VI'],
            'the leading digits are not at the start' => [1, '1242345678', null],
            'only some of the leading digits' => [1, '24', null],
            'leading digits that are a character class' => [7, '9123456789', 'RU'],
            'one leading digit' => [7, '7012345678', 'KZ'],
            'no region has these leading digits' => [7, '1234567890', null],
            'no region has leading digits' => [44, '1534456789', 'JE'],
        ];
    }

    #[DataProvider('numbersOfSharedCallingCodes')]
    public function testRegionOfANumberOfASharedCallingCode(int $countryCode, string $nationalNumber, ?string $region): void
    {
        $number = (new PhoneNumber())->setCountryCode($countryCode)->setNationalNumber($nationalNumber);

        self::assertSame($region, self::$phoneUtil->getRegionCodeForNumber($number));
        self::assertSame($region, self::$withoutShortcuts->getRegionCodeForNumber($number));
    }

    /**
     * PhoneNumberUtil makes the list of supported regions of this library's map when it is asked
     * for it. A subclass has it from the start, because it can read the property.
     */
    public function testListOfSupportedRegions(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance();
        PhoneNumberUtil::resetInstance();
        $list = new ReflectionProperty(PhoneNumberUtil::class, 'supportedRegions');

        $before = $list->getValue($phoneUtil);
        $regions = $phoneUtil->getSupportedRegions();
        $after = $list->getValue($phoneUtil);

        self::assertSame([], $before);
        self::assertCount(count(CountryCodeToRegionCodeMap::SUPPORTED_REGIONS), $regions);
        self::assertSame(CountryCodeToRegionCodeMap::SUPPORTED_REGIONS, array_fill_keys($regions, true));
        self::assertSame($regions, $after);

        // A list that is there is not made again.
        $withList = PhoneNumberUtil::getInstance();
        PhoneNumberUtil::resetInstance();
        $list->setValue($withList, ['GB']);
        self::assertSame(['GB'], $withList->getSupportedRegions());

        PhoneNumberUtilWithoutShortcuts::resetInstance();
        self::$withoutShortcuts = PhoneNumberUtilWithoutShortcuts::getInstance();
        self::assertSame($regions, $list->getValue(self::$withoutShortcuts));
        self::assertSame($regions, self::$withoutShortcuts->getSupportedRegions());

        // A map without regions.
        $phoneUtil = PhoneNumberUtil::getInstance('libphonenumber\data\PhoneNumberMetadata_', [1 => [], 800 => ['001']]);
        PhoneNumberUtil::resetInstance();
        self::assertSame([], $phoneUtil->getSupportedRegions());
        self::assertSame([800], $phoneUtil->getSupportedGlobalNetworkCallingCodes());
    }

    /**
     * @return array<string,array{string,string}>
     */
    public static function charactersToDial(): array
    {
        return [
            'digits' => ['0123456789', '0123456789'],
            'the other diallable characters' => ['+*#', '+*#'],
            'punctuation' => ['+44 (0) 20-7031.3000 #5*', '+4402070313000#5*'],
            'letters' => ['1-800-Flowers', '1800'],
            'digits of other scripts' => ["\u{FF11}\u{0662}3", '3'],
            'other plus signs and stars' => ["\u{FF0B}1\u{2217}\u{FF0A}\u{FF03}", '1'],
            'a letter whose upper case has two letters' => ["1\u{DF}2", '12'],
            'malformed UTF-8' => ["1\xC3" . "2\xE2\x82" . "3\x80", '123'],
            'control characters' => ["1\0" . "2\n3", '123'],
            'nothing to dial' => ['abc', ''],
            'nothing' => ['', ''],
        ];
    }

    #[DataProvider('charactersToDial')]
    public function testDiallableCharacters(string $number, string $expected): void
    {
        self::assertSame($expected, PhoneNumberUtil::normalizeDiallableCharsOnly($number));
        self::assertSame($expected, PhoneNumberUtilWithoutShortcuts::normalizeDiallableCharsOnly($number));
    }

    /**
     * The shorter routes of format() for the two formats that need the least.
     */
    public function testFormatsWithAndWithoutExtension(): void
    {
        foreach ([self::$phoneUtil, self::$withoutShortcuts] as $phoneUtil) {
            $number = self::number('2070313000');
            self::assertSame('+442070313000', $phoneUtil->format($number, PhoneNumberFormat::E164));
            self::assertSame('020 7031 3000', $phoneUtil->format($number, PhoneNumberFormat::NATIONAL));
            self::assertSame('+44 20 7031 3000', $phoneUtil->format($number, PhoneNumberFormat::INTERNATIONAL));

            $number->setExtension('5');
            self::assertSame('+442070313000', $phoneUtil->format($number, PhoneNumberFormat::E164));
            self::assertSame('020 7031 3000 x5', $phoneUtil->format($number, PhoneNumberFormat::NATIONAL));
            self::assertSame('+44 20 7031 3000 x5', $phoneUtil->format($number, PhoneNumberFormat::INTERNATIONAL));

            // An empty extension is none.
            $number->setExtension('');
            self::assertSame('020 7031 3000', $phoneUtil->format($number, PhoneNumberFormat::NATIONAL));

            // A calling code that is not one, and a number with leading zeros.
            $number = (new PhoneNumber())->setCountryCode(999)->setNationalNumber('12345');
            self::assertSame('+99912345', $phoneUtil->format($number, PhoneNumberFormat::E164));
            self::assertSame('12345', $phoneUtil->format($number, PhoneNumberFormat::NATIONAL));
            $number = (new PhoneNumber())->setCountryCode(39)->setNationalNumber('236618300')->setItalianLeadingZero(true);
            self::assertSame('+390236618300', $phoneUtil->format($number, PhoneNumberFormat::E164));
            self::assertSame('02 3661 8300', $phoneUtil->format($number, PhoneNumberFormat::NATIONAL));
        }
    }

    /**
     * @return array<string,array{string,string,string,bool,?int}> What is written, the region, the
     *                                                             national number and its leading zeros
     */
    public static function numbersWithAndWithoutLeadingZeros(): array
    {
        return [
            'no leading zero' => ['020 7031 3000', 'GB', '2070313000', false, null],
            'a leading zero' => ['02 3661 8300', 'IT', '236618300', true, null],
            'a leading zero, international' => ['+39 02 3661 8300', 'GB', '236618300', true, null],
            'two leading zeros' => ['+39 0023 661 830', 'IT', '23661830', true, 2],
            'only zeros' => ['+39 000', 'IT', '0', true, 2],
            'a zero inside' => ['+39 320 1234567', 'IT', '3201234567', false, null],
        ];
    }

    #[DataProvider('numbersWithAndWithoutLeadingZeros')]
    public function testLeadingZerosOfAPlainNumber(string $written, string $region, string $nationalNumber, bool $leadingZero, ?int $numberOfLeadingZeros): void
    {
        $number = new PhoneNumber();
        self::assertTrue((new ReflectionMethod(PhoneNumberUtil::class, 'parsePlainNumber'))->invoke(self::$phoneUtil, $written, $region, false, $number));

        self::assertSame($nationalNumber, $number->getNationalNumber());
        self::assertSame($leadingZero, $number->hasItalianLeadingZero());
        self::assertSame($numberOfLeadingZeros !== null, $number->hasNumberOfLeadingZeros());
        self::assertSame($numberOfLeadingZeros ?? 1, $number->getNumberOfLeadingZeros());
        self::assertEquals(self::$withoutShortcuts->parse($written, $region), $number);
    }

    /**
     * The leading digits are those of the metadata of this library, so other metadata has its own.
     */
    public function testLeadingDigitsOfOtherMetadata(): void
    {
        PhoneNumberUtil::resetInstance();
        $phoneUtil = PhoneNumberUtil::getInstance(__NAMESPACE__ . '\PhoneMetadataWithOtherLookups_', [1 => ['GB', 'BS']]);
        PhoneNumberUtil::resetInstance();

        self::assertSame('GB', $phoneUtil->getRegionCodeForNumber((new PhoneNumber())->setCountryCode(1)->setNationalNumber('2423456789')));
    }

    /**
     * The formats with a national prefix are kept, but a process that makes its own formats must not
     * keep more and more of them.
     */
    public function testKeepsALimitedNumberOfFormats(): void
    {
        $limit = (new ReflectionClass(PhoneNumberUtil::class))->getConstant('MAX_FORMATS_WITH_NATIONAL_PREFIX');
        self::assertIsInt($limit);
        $kept = new ReflectionProperty(PhoneNumberUtil::class, 'formatsWithNationalPrefix');
        $count = new ReflectionProperty(PhoneNumberUtil::class, 'formatsWithNationalPrefixCount');

        $phoneUtil = self::utilWithOtherLookups();
        $count->setValue($phoneUtil, $limit - 2);
        $format = static fn(string $rule) => $phoneUtil->formatNsnUsingPattern(
            '2012345678',
            (new NumberFormat())->setPattern('(\d{2})(\d{8})')->setFormat('$1 $2')->setNationalPrefixFormattingRule($rule),
            PhoneNumberFormat::NATIONAL
        );

        self::assertSame('020 12345678', $format('0$1'));
        self::assertSame('020 12345678', $format('0$1'));
        self::assertSame('(020) 12345678', $format('(0$1)'));
        self::assertSame(['$1 $2' => ['0$1' => '0$1 $2', '(0$1)' => '(0$1) $2']], $kept->getValue($phoneUtil));
        self::assertSame($limit, $count->getValue($phoneUtil));

        self::assertSame('0-20 12345678', $format('0-$1'));
        self::assertSame(['$1 $2' => ['0-$1' => '0-$1 $2']], $kept->getValue($phoneUtil));
        self::assertSame(1, $count->getValue($phoneUtil));
    }

    /**
     * @return array<string,array{string,?string,?string}> A number, the region and what is parsed, or
     *                                                     null when this is left to the usual way
     */
    public static function numbersForTheDirectRoute(): array
    {
        return [
            'national' => ['020 7031 3000', 'GB', '+442070313000'],
            'national, punctuation' => ['(020) 7031-3000.', 'GB', '+442070313000'],
            'national, without prefix' => ['20/7031/3000', 'GB', '+442070313000'],
            'national, lower case region' => ['020 7031 3000', 'gb', '+442070313000'],
            'international, same region' => ['+44 20 7031 3000', 'GB', '+442070313000'],
            'international, other region' => ['+44 20 7031 3000', 'US', '+442070313000'],
            'international, no region' => ['+44 20 7031 3000', null, '+442070313000'],
            'international, unknown region' => ['(++44) 020 7031 3000', 'ZZ', '+442070313000'],
            'international, no country' => ['+800 1234 5678', 'GB', '+80012345678'],
            'shortest national' => ['12', 'GB', '+4412'],
            'shortest international' => ['+44 12', null, '+4412'],
            'longest' => ['+44 20703130001234567', null, '+4420703130001234567'],
            'longest input' => ['+44 2070313000' . str_repeat('.', 236), null, '+442070313000'],
            'carrier code' => ['0 15 31 3121 5000', 'BR', '+553131215000'],
            'transformed' => ['0343 15 555 1212', 'AR', '+5493435551212'],

            'letters' => ['020 7031 FLAT', 'GB', null],
            'extension' => ['020 7031 3000 x5', 'GB', null],
            'other digits' => ['０２０ ７０３１ ３０００', 'GB', null],
            'other plus sign' => ['＋44 20 7031 3000', 'GB', null],
            'plus sign after a digit' => ['0+44 20 7031 3000', 'GB', null],
            'line break' => ["020 7031 3000\n", 'GB', null],
            'national, no region' => ['020 7031 3000', null, null],
            'national, unknown region' => ['020 7031 3000', 'ZZ', null],
            'international prefix' => ['00 44 20 7031 3000', 'GB', null],
            'one of the international prefixes' => ['0011 44 20 7031 3000', 'AU', null],
            'calling code without plus sign' => ['44 20 7031 3000', 'GB', null],
            'unknown calling code' => ['+999 1234567', 'GB', null],
            'calling code only' => ['+44', 'GB', null],
            'too short' => ['1', 'GB', null],
            'too short after calling code' => ['+44 1', 'GB', null],
            'too short after national prefix' => ['0 1', 'GB', null],
            'too long' => ['+44 207031300012345678', null, null],
            'too long input' => ['+44 2070313000' . str_repeat('.', 237), null, null],
            'nothing' => ['', 'GB', null],
        ];
    }

    #[DataProvider('numbersForTheDirectRoute')]
    public function testDirectRouteOfParse(string $written, ?string $region, ?string $expected): void
    {
        $number = new PhoneNumber();
        $parsed = (new ReflectionMethod(PhoneNumberUtil::class, 'parsePlainNumber'))->invoke(self::$phoneUtil, $written, $region, true, $number);

        self::assertSame($expected !== null, $parsed);
        if ($expected === null) {
            self::assertEquals(new PhoneNumber(), $number);
        } else {
            self::assertSame($expected, self::$phoneUtil->format($number, PhoneNumberFormat::E164));
            self::assertEquals(self::$withoutShortcuts->parseAndKeepRawInput($written, $region), $number);
        }
    }

    public function testLongestInput(): void
    {
        $limit = 250;
        foreach (['', ' ext. 5'] as $extension) {
            foreach (['.', "\u{2010}"] as $punctuation) {
                $start = '+44 20 7031 3000' . $extension;
                $written = $start . str_repeat($punctuation, $limit - strlen($start));

                self::assertSame(
                    $extension === '' ? null : '5',
                    self::$phoneUtil->parse($written)->getExtension()
                );

                try {
                    self::$phoneUtil->parse($written . $punctuation);
                    self::fail('One character too many');
                } catch (NumberParseException $e) {
                    self::assertSame(NumberParseException::TOO_LONG, $e->getErrorType());
                }
            }
        }
    }

    public function testPunctuationAtTheEndIsNotPartOfTheNumber(): void
    {
        foreach (['020 7031 3000', "020 7031 3000\n", '020 7031 3000/', "020 7031 3000\u{2010}", ".020 7031 3000 \n"] as $written) {
            self::assertSame('020 7031 3000', PhoneNumberUtil::extractPossibleNumber($written));
        }
        self::assertSame('020 7031 3000 x5#', PhoneNumberUtil::extractPossibleNumber('020 7031 3000 x5#;'));
        self::assertSame('0800 FLAT', PhoneNumberUtil::extractPossibleNumber('0800 FLAT!'));
        self::assertSame("0800\n1", PhoneNumberUtil::extractPossibleNumber("0800\n1"));
    }

    /**
     * Searching for an extension and checking that a number is viable takes most of the time of
     * parsing, and most numbers need neither.
     */
    public function testParsesPlainNumbersWithoutTheLongPatterns(): void
    {
        $class = new ReflectionClass(PhoneNumberUtil::class);
        $patterns = [];
        foreach (['EXTN_PATTERN', 'VALID_PHONE_NUMBER_PATTERN'] as $pattern) {
            $patterns[$pattern] = $class->getStaticPropertyValue($pattern);
            // Matches nothing.
            $class->setStaticPropertyValue($pattern, '/(?!)/');
        }

        try {
            self::assertSame('2070313000', self::$phoneUtil->parse('(020) 7031-3000', 'GB')->getNationalNumber());

            foreach ([[self::$phoneUtil, '020 7031 3000 x5'], [self::$withoutShortcuts, '(020) 7031-3000']] as [$phoneUtil, $written]) {
                try {
                    $phoneUtil->parse($written, 'GB');
                    self::fail($written . ' needs the pattern');
                } catch (NumberParseException $e) {
                    self::assertSame(NumberParseException::NOT_A_NUMBER, $e->getErrorType());
                }
            }

            // A new instance does not build them again, which would take a third of its time.
            PhoneNumberUtil::resetInstance();
            PhoneNumberUtil::getInstance();
            self::assertSame('/(?!)/', $class->getStaticPropertyValue('EXTN_PATTERN'));
        } finally {
            foreach ($patterns as $pattern => $value) {
                $class->setStaticPropertyValue($pattern, $value);
            }
        }
    }

    /**
     * @return array<string,array{bool}>
     */
    public static function waysToConstruct(): array
    {
        return [
            'with the constructor of PhoneNumberUtil' => [true],
            'without the constructor of PhoneNumberUtil' => [false],
        ];
    }

    /**
     * A subclass can have a constructor of its own, and does not have to call the one of
     * PhoneNumberUtil in it.
     */
    #[DataProvider('waysToConstruct')]
    public function testSubclassWithItsOwnConstructor(bool $callParent): void
    {
        $subclass = new PhoneNumberUtilWithOwnConstructor(
            new MultiFileMetadataSourceImpl(),
            CountryCodeToRegionCodeMap::COUNTRY_CODE_TO_REGION_CODE_MAP,
            $callParent,
        );

        self::assertFalse((new ReflectionProperty(PhoneNumberUtil::class, 'shortcutsAllowed'))->getValue($subclass));
        $regions = self::$phoneUtil->getSupportedRegions();
        self::assertSame($regions, (new ReflectionProperty(PhoneNumberUtil::class, 'supportedRegions'))->getValue($subclass));
        self::assertSame($regions, $subclass->getSupportedRegions());

        foreach ([['020 7031 3000', 'GB'], ['+16502530000', null], ['242 365 1234', 'BS'], ['+800 1234 5678', null], ['12', 'GB']] as [$input, $region]) {
            $number = $subclass->parse($input, $region);
            self::assertEquals(self::$phoneUtil->parse($input, $region), $number);
            self::assertSame(self::$phoneUtil->isValidNumber($number), $subclass->isValidNumber($number));
            self::assertSame(self::$phoneUtil->getNumberType($number), $subclass->getNumberType($number));
            self::assertSame(self::$phoneUtil->getRegionCodeForNumber($number), $subclass->getRegionCodeForNumber($number));
            foreach (PhoneNumberFormat::cases() as $format) {
                self::assertSame(self::$phoneUtil->format($number, $format), $subclass->format($number, $format));
            }
        }
    }

    /**
     * The shortcuts skip methods that a subclass can override, so a subclass does not take them.
     */
    public function testMethodsOfASubclassAreCalled(): void
    {
        PhoneNumberUtilWithOverrides::resetInstance();
        $subclass = PhoneNumberUtilWithOverrides::getInstance();
        PhoneNumberUtilWithOverrides::resetInstance();
        $number = (new PhoneNumber())->setCountryCode(44)->setNationalNumber('2070313000');

        $calls = [
            'parse' => [
                static fn() => $subclass->parse('020 7031 3000', 'GB'),
                ['extractPossibleNumber', 'isPhoneContextValid', 'isViablePhoneNumber', 'maybeStripExtension', 'maybeExtractCountryCode', 'normalizeDigits', 'parsePrefixAsIdd', 'maybeStripNationalPrefixAndCarrierCode', 'testNumberLength', 'getNumberDescByType'],
            ],
            'isValidNumber' => [
                static fn() => $subclass->isValidNumber($number),
                ['getRegionCodeForNumber', 'getRegionCodeForNumberFromRegionList', 'isValidNumberForRegion', 'getNumberTypeHelper', 'isNumberMatchingDesc'],
            ],
            'getNumberType' => [
                static fn() => $subclass->getNumberType($number),
                ['getRegionCodeForNumber', 'getNumberTypeHelper', 'isNumberMatchingDesc'],
            ],
            'getRegionCodeForNumber' => [
                static fn() => $subclass->getRegionCodeForNumber($number),
                ['getRegionCodeForNumberFromRegionList', 'getMetadataForRegion', 'getNumberTypeHelper'],
            ],
            'format' => [
                static fn() => $subclass->format($number, PhoneNumberFormat::NATIONAL),
                ['hasValidCountryCallingCode', 'getRegionCodeForCountryCode', 'chooseFormattingPatternForNumber', 'formatNsnUsingPattern', 'maybeAppendFormattedExtension', 'prefixNumberWithCountryCallingCode'],
            ],
            'format, E164' => [
                static fn() => $subclass->format($number, PhoneNumberFormat::E164),
                ['prefixNumberWithCountryCallingCode'],
            ],
            'normalizeDiallableCharsOnly' => [
                static fn() => $subclass::normalizeDiallableCharsOnly('(020) 7031 3000'),
                ['normalizeHelper'],
            ],
            'normalize' => [
                static fn() => $subclass::normalize('(020) 7031 3000'),
                ['normalizeDigits'],
            ],
        ];
        foreach ($calls as $name => [$call, $expected]) {
            PhoneNumberUtilWithOverrides::$calls = [];
            $call();
            self::assertSame([], array_diff($expected, array_keys(PhoneNumberUtilWithOverrides::$calls)), 'Not called by ' . $name . '()');
        }

        // However often it is asked.
        for ($time = 0; $time < 20; $time++) {
            PhoneNumberUtilWithOverrides::$calls = [];
            $subclass->isPossibleNumber($number);
            self::assertArrayHasKey('getNumberDescByType', PhoneNumberUtilWithOverrides::$calls);
        }
    }

    public function testPatternsOfASubclassAreUsed(): void
    {
        PhoneNumberUtilWithOverrides::resetInstance();
        $subclass = PhoneNumberUtilWithOverrides::getInstance();
        PhoneNumberUtilWithOverrides::resetInstance();

        $number = $subclass->parse('020 7031 3000 poste 12', 'GB');
        self::assertSame('2070313000', $number->getNationalNumber());
        self::assertSame('12', $number->getExtension());

        self::assertNull(self::$phoneUtil->parse('020 7031 3000 poste 12', 'GB')->getExtension());
    }
}

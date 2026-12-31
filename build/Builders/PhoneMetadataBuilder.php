<?php

declare(strict_types=1);

namespace libphonenumber\buildtools\Builders;

use libphonenumber\NumberFormat;
use libphonenumber\PhoneMetadata;
use libphonenumber\PhoneNumberDesc;
use libphonenumber\PhoneNumberType;
use libphonenumber\PhoneNumberUtil;
use Nette\PhpGenerator\ClassManipulator;
use Nette\PhpGenerator\PhpFile;
use ReflectionClass;
use Exception;
use RuntimeException;

/**
 * @internal
 */
class PhoneMetadataBuilder extends PhoneMetadata
{
    /**
     * These are constants we want to create in toFile())
     * @var array<string,mixed>
     */
    private array $constants = [];

    public function setId(string $value): static
    {
        $this->constants['ID'] = $value;
        return $this;
    }

    public function setCountryCode(int $value): static
    {
        $this->constants['COUNTRY_CODE'] = $value;
        return $this;
    }

    /**
     * Only used for metadata generation
     */
    public function getCountryCode(): ?int
    {
        return $this->constants['COUNTRY_CODE'] ?? null;
    }

    /**
     * Only used for metadata generation
     */
    public function getId(): ?string
    {
        return $this->constants['ID'] ?? null;
    }

    public function setLeadingDigits(string $value): static
    {
        $this->constants['LEADING_DIGITS'] = $value;
        return $this;
    }

    /**
     * Only used for metadata generation
     */
    public function getLeadingDigits(): ?string
    {
        return $this->constants['LEADING_DIGITS'] ?? null;
    }

    public function setPreferredInternationalPrefix(string $value): static
    {
        $this->preferredInternationalPrefix = $value;
        return $this;
    }

    public function setNationalPrefixForParsing(string $value): static
    {
        $this->nationalPrefixForParsing = $value;
        return $this;
    }

    public function setNationalPrefixTransformRule(string $value): static
    {
        $this->nationalPrefixTransformRule = $value;
        return $this;
    }

    public function setNationalPrefix(string $value): static
    {
        $this->constants['NATIONAL_PREFIX'] = $value;
        return $this;
    }

    /**
     * Only used for metadata generation
     */
    public function getNationalPrefix(): ?string
    {
        return $this->constants['NATIONAL_PREFIX'] ?? null;
    }

    public function setPreferredExtnPrefix(string $value): static
    {
        $this->preferredExtnPrefix = $value;
        return $this;
    }

    public function setMainCountryForCode(bool $value): static
    {
        $this->mainCountryForCode = $value;
        return $this;
    }

    public function setMobileNumberPortableRegion(bool $value): static
    {
        $this->mobileNumberPortableRegion = $value;
        return $this;
    }

    public function addNumberFormat(NumberFormat $value): static
    {
        $this->numberFormat[] = $value;
        return $this;
    }

    public function addIntlNumberFormat(NumberFormat $value): static
    {
        $this->intlNumberFormat[] = $value;
        return $this;
    }

    public function clearIntlNumberFormat(): static
    {
        $this->intlNumberFormat = [];
        return $this;
    }

    // Add missing setters from PhoneMetadata
    public function setGeneralDesc(PhoneNumberDesc $value): static
    {
        $this->generalDesc = $value;
        return $this;
    }

    public function setFixedLine(PhoneNumberDesc $value): static
    {
        $this->fixedLine = $value;
        return $this;
    }

    public function setMobile(PhoneNumberDesc $value): static
    {
        $this->mobile = $value;
        return $this;
    }

    public function setTollFree(PhoneNumberDesc $value): static
    {
        $this->tollFree = $value;
        return $this;
    }

    public function setPremiumRate(PhoneNumberDesc $value): static
    {
        $this->premiumRate = $value;
        return $this;
    }

    public function setSharedCost(PhoneNumberDesc $value): static
    {
        $this->sharedCost = $value;
        return $this;
    }

    public function setPersonalNumber(PhoneNumberDesc $value): static
    {
        $this->personalNumber = $value;
        return $this;
    }

    public function setVoip(PhoneNumberDesc $value): static
    {
        $this->voip = $value;
        return $this;
    }

    public function setPager(PhoneNumberDesc $value): static
    {
        $this->pager = $value;
        return $this;
    }

    public function setUan(PhoneNumberDesc $value): static
    {
        $this->uan = $value;
        return $this;
    }

    public function setEmergency(PhoneNumberDesc $value): static
    {
        $this->emergency = $value;
        return $this;
    }

    public function setVoicemail(PhoneNumberDesc $value): static
    {
        $this->voicemail = $value;
        return $this;
    }

    public function setShortCode(PhoneNumberDesc $value): static
    {
        $this->short_code = $value;
        return $this;
    }

    public function setStandardRate(PhoneNumberDesc $value): static
    {
        $this->standard_rate = $value;
        return $this;
    }

    public function setCarrierSpecific(PhoneNumberDesc $value): static
    {
        $this->carrierSpecific = $value;
        return $this;
    }

    public function setSmsServices(PhoneNumberDesc $value): static
    {
        $this->smsServices = $value;
        return $this;
    }

    public function setNoInternationalDialling(PhoneNumberDesc $value): static
    {
        $this->noInternationalDialling = $value;
        return $this;
    }

    public function setSameMobileAndFixedLinePattern(bool $value): static
    {
        $this->sameMobileAndFixedLinePattern = $value;
        return $this;
    }

    /**
     * @param bool $withLookups Whether to work out the regular expressions that find the type of a
     *                          number and the format for a number with one search. Only
     *                          PhoneNumberUtil looks for them, so the short number metadata and the
     *                          alternate formats are written without.
     */
    public function toFile(string $className, string $namespaceName, bool $withLookups = false): PhpFile
    {
        $file = new PhpFile();
        $file->setStrictTypes();

        $namespace = $file->addNamespace($namespaceName);
        $namespace->addUse(PhoneMetadata::class);

        $class = $namespace->addClass($className);
        $class->addComment('@internal');
        $class->setExtends(PhoneMetadata::class);

        $manipulator = new ClassManipulator($class);
        $parentReflection = new ReflectionClass(PhoneMetadata::class);
        $reflection = new ReflectionClass($this);

        foreach ($reflection->getConstants() as $name => $value) {
            $parentValue = $parentReflection->hasConstant($name) ? $parentReflection->getConstant($name) : null;

            if ($parentValue !== $value) {
                $constant = $class->addConstant($name, $value);
                $constant->setProtected();
            }
        }

        foreach ($this->constants as $name => $value) {
            $parentValue = $parentReflection->hasConstant($name) ? $parentReflection->getConstant($name) : null;

            if ($class->hasConstant($name)) {
                $class->getConstant($name)->setValue($value);
            } else {
                $constant = $class->addConstant($name, $value);
                $constant->setProtected();
            }

            if ($parentValue === $value) {
                // Same value as the parent, remove it to inherit
                $class->removeConstant($name);
            }
        }

        foreach ($reflection->getProperties() as $property) {
            if (!$property->isInitialized($this)) {
                // Skip uninitialized properties
                continue;
            }

            if ($property->isPrivate()) {
                // Skip private properties, these are only used by the builder itself
                continue;
            }

            $propertyValue = $property->getValue($this);

            // Check parent class for the property value
            $parentProperty = $parentReflection->getProperty($property->getName());
            $parentValue = $parentProperty->getDefaultValue();

            if ($propertyValue === $parentValue) {
                continue;
            }

            if (is_scalar($propertyValue) || is_null($propertyValue)) {
                $manipulator->inheritProperty($property->getName())->setValue($propertyValue);
                continue;
            }

            // Descriptions and formats are written as the data to make them from. PhoneMetadata
            // makes the objects when they are first asked for.
            if (is_array($propertyValue)) {
                $formats = [];
                foreach ($propertyValue as $value) {
                    if (!$value instanceof NumberFormat) {
                        throw new Exception('Unsupported type: ' . gettype($value));
                    }

                    $formats[] = self::numberFormatData($value, $property->getName() === 'numberFormat');
                }

                if ($formats !== []) {
                    $class->addConstant(self::constantName($property->getName()), $formats)->setProtected();
                }
                continue;
            }

            if (!$propertyValue instanceof PhoneNumberDesc) {
                throw new RuntimeException('Unsupported type: ' . gettype($propertyValue));
            }

            $descData = self::descData($propertyValue);
            if ($descData !== null) {
                $class->addConstant(self::constantName($property->getName()), $descData)->setProtected();
            }
        }

        if ($withLookups) {
            $numberTypePatterns = self::combineNumberTypePatterns($this);
            if ($numberTypePatterns !== null) {
                $class->addConstant('NUMBER_TYPE_PATTERNS', $numberTypePatterns)->setProtected();
            }

            $numberFormatChoice = self::combineFormatPatterns($this->numberFormat);
            if ($numberFormatChoice !== null) {
                $class->addConstant('NUMBER_FORMAT_CHOICE', $numberFormatChoice)->setProtected();
            }

            $intlNumberFormatChoice = self::combineFormatPatterns($this->intlNumberFormat);
            if ($intlNumberFormatChoice !== null) {
                $class->addConstant('INTL_NUMBER_FORMAT_CHOICE', $intlNumberFormatChoice)->setProtected();
            }
        }

        return $file;
    }

    /**
     * The name of the constant that holds the data of a property: "numberFormat" is "NUMBER_FORMAT".
     */
    private static function constantName(string $propertyName): string
    {
        return strtoupper((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $propertyName));
    }

    /**
     * What PhoneNumberDesc::fromArray() makes a description from. An empty array is a description
     * without data, and null is one that the metadata does not have.
     *
     * @return array{?string,?string,int[],int[]}|array{}|null
     */
    public static function descData(PhoneNumberDesc $desc): ?array
    {
        $hasData = $desc->hasNationalNumberPattern() || $desc->hasExampleNumber() || $desc->getPossibleLengthLocalOnly() !== [];
        if (!$hasData && $desc->getPossibleLength() === [-1]) {
            // Our PhoneNumberDesc is empty
            return [];
        }

        if (!$hasData && $desc->getPossibleLength() === []) {
            return null;
        }

        return [
            $desc->hasNationalNumberPattern() ? $desc->getNationalNumberPattern() : null,
            $desc->hasExampleNumber() ? $desc->getExampleNumber() : null,
            $desc->getPossibleLength(),
            $desc->getPossibleLengthLocalOnly(),
        ];
    }

    /**
     * What NumberFormat::fromArray() makes a format from. A national format with a national prefix
     * formatting rule also gets its format with that rule applied, which is what
     * PhoneNumberUtil::formatNsnUsingPattern() formats a national number with.
     *
     * @return array{0:string,1:string,2:string[],3:?string,4:?string,5:?bool,6?:string}
     */
    public static function numberFormatData(NumberFormat $format, bool $withNationalFormat): array
    {
        $data = [
            $format->getPattern(),
            $format->getFormat(),
            $format->leadingDigitPatterns(),
            $format->hasNationalPrefixFormattingRule() && $format->getNationalPrefixFormattingRule() !== ''
                ? $format->getNationalPrefixFormattingRule()
                : null,
            $format->hasDomesticCarrierCodeFormattingRule() && $format->getDomesticCarrierCodeFormattingRule() !== ''
                ? $format->getDomesticCarrierCodeFormattingRule()
                : null,
            $format->hasNationalPrefixOptionalWhenFormatting() ? $format->getNationalPrefixOptionalWhenFormatting() : null,
        ];

        if ($withNationalFormat && $data[3] !== null) {
            $data[] = PhoneNumberUtil::applyNationalPrefixFormattingRule($data[1], $data[3]);
        }

        return $data;
    }

    /**
     * Builds the regular expressions that find the type of a number with one search, one for each
     * length that a number of the region can have. A number of another length has no type.
     *
     * In each expression the alternatives are the descriptions in the order that
     * PhoneNumberUtil::getNumberTypeHelper() checks them in, and the first one that matches wins,
     * as it does there. A description is left out where PhoneNumberUtil::isNumberMatchingDesc()
     * would reject every number of that length.
     *
     * @return array<int,string>|null Null if the lengths are not known, or a pattern is not simple
     *                                enough to be combined safely
     */
    public static function combineNumberTypePatterns(PhoneMetadata $metadata): ?array
    {
        $generalDesc = $metadata->getGeneralDesc();
        if ($generalDesc === null || $generalDesc->getPossibleLength() === []) {
            return null;
        }

        $combined = [];
        foreach ($generalDesc->getPossibleLength() as $length) {
            $general = self::patternForLength($generalDesc, $length);
            if ($general === null) {
                continue;
            }

            $patterns = [
                PhoneNumberType::PREMIUM_RATE->value => self::patternForLength($metadata->getPremiumRate(), $length),
                PhoneNumberType::TOLL_FREE->value => self::patternForLength($metadata->getTollFree(), $length),
                PhoneNumberType::SHARED_COST->value => self::patternForLength($metadata->getSharedCost(), $length),
                PhoneNumberType::VOIP->value => self::patternForLength($metadata->getVoip(), $length),
                PhoneNumberType::PERSONAL_NUMBER->value => self::patternForLength($metadata->getPersonalNumber(), $length),
                PhoneNumberType::PAGER->value => self::patternForLength($metadata->getPager(), $length),
                PhoneNumberType::UAN->value => self::patternForLength($metadata->getUan(), $length),
                PhoneNumberType::VOICEMAIL->value => self::patternForLength($metadata->getVoicemail(), $length),
            ];

            $alternatives = [];
            foreach ($patterns as $type => $pattern) {
                if ($pattern !== null) {
                    $alternatives[] = '(?:' . $pattern . ')$(*MARK:' . $type . ')';
                }
            }

            $fixedLine = self::patternForLength($metadata->getFixedLine(), $length);
            // The mobile description is not checked when it has the same pattern as the fixed-line one.
            $mobile = $metadata->getSameMobileAndFixedLinePattern() ? null : self::patternForLength($metadata->getMobile(), $length);
            if ($fixedLine !== null && $metadata->getSameMobileAndFixedLinePattern()) {
                $alternatives[] = '(?:' . $fixedLine . ')$(*MARK:' . PhoneNumberType::FIXED_LINE_OR_MOBILE->value . ')';
            } elseif ($fixedLine !== null) {
                if ($mobile !== null) {
                    $alternatives[] = '(?=(?:' . $fixedLine . ')$)(?:' . $mobile . ')$(*MARK:' . PhoneNumberType::FIXED_LINE_OR_MOBILE->value . ')';
                }
                $alternatives[] = '(?:' . $fixedLine . ')$(*MARK:' . PhoneNumberType::FIXED_LINE->value . ')';
            }
            if ($mobile !== null) {
                $alternatives[] = '(?:' . $mobile . ')$(*MARK:' . PhoneNumberType::MOBILE->value . ')';
            }

            if ($alternatives === []) {
                continue;
            }

            foreach ([$general, $fixedLine, $mobile, ...$patterns] as $pattern) {
                if ($pattern !== null && !self::canBeCombined($pattern)) {
                    return null;
                }
            }

            // The number has to match the general description too. The expression is only used for
            // numbers of ASCII digits, so the flags for Unicode and for ignoring case would not
            // change the result.
            $combined[$length] = '/^(?=(?:' . $general . ')$)(?:' . implode('|', $alternatives) . ')/';
        }

        return $combined;
    }

    /**
     * Builds the regular expression that finds the format for a number with one search. The
     * alternatives are in the order of the formats, and the first one that matches wins, as it does
     * in PhoneNumberUtil::chooseFormattingPatternForNumber().
     *
     * @param NumberFormat[] $formats
     * @return string|null Null if there is no format, or a pattern is not simple enough to be
     *                     combined safely
     */
    public static function combineFormatPatterns(array $formats): ?string
    {
        $alternatives = [];
        foreach (array_values($formats) as $index => $format) {
            $pattern = $format->getPattern();
            $leadingDigitsPatterns = $format->leadingDigitPatterns();
            $size = count($leadingDigitsPatterns);
            // We always use the last leading_digits_pattern, as it is the most detailed.
            $leadingDigitsPattern = $size === 0 ? '' : $leadingDigitsPatterns[$size - 1];
            if (!self::canBeCombined($pattern) || !self::canBeCombined($leadingDigitsPattern)) {
                return null;
            }

            $alternatives[] = ($size === 0 ? '' : '(?=(?:' . $leadingDigitsPattern . '))')
                . '(?:' . $pattern . ')$(*MARK:' . $index . ')';
        }

        // The flags for Unicode and for ignoring case would not change the result, as in
        // combineNumberTypePatterns(). The formats are alternatives of a group that numbers the
        // capturing groups of each one from 1 again. A search then returns only the groups of the
        // format it found, and not an empty one for every group of the formats before it.
        return $alternatives === [] ? null : '/^(?|' . implode('|', $alternatives) . ')/';
    }

    /**
     * Returns the pattern of a description, or null where PhoneNumberUtil::isNumberMatchingDesc()
     * would return false for every number of the given length.
     */
    private static function patternForLength(?PhoneNumberDesc $numberDesc, int $length): ?string
    {
        if ($numberDesc === null) {
            return null;
        }

        $possibleLengths = $numberDesc->getPossibleLength();
        if (count($possibleLengths) > 0 && !in_array($length, $possibleLengths, true)) {
            return null;
        }

        $pattern = $numberDesc->getNationalNumberPattern();

        return $pattern === '' ? null : $pattern;
    }

    /**
     * Whether a pattern from the metadata can be one alternative of a larger regular expression
     * without changing what it matches. That is so when it only has digits, "\d", character classes,
     * quantifiers, alternatives and groups: nothing that refers to a group by its number, and
     * nothing that changes how the rest of the expression is read.
     */
    private static function canBeCombined(string $pattern): bool
    {
        return preg_match('/^(?:\\(\\?:|\\((?!\\?)|[0-9)\\[\\]{}|,\\-^?+*]|\\\\d)*+$/D', $pattern) === 1;
    }
}

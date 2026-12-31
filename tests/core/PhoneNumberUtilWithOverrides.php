<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\NumberFormat;
use libphonenumber\PhoneMetadata;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberDesc;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberType;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\ValidationResult;

/**
 * A subclass that overrides methods which PhoneNumberUtil itself does not always call, because its
 * shortcuts skip them. It keeps the names of the ones that are called.
 *
 * It also has another way to write an extension. The patterns that are built from that are its own
 * static properties, so that PhoneNumberUtil keeps the usual ones.
 *
 * @internal
 */
class PhoneNumberUtilWithOverrides extends PhoneNumberUtil
{
    protected static ?PhoneNumberUtil $instance = null;

    protected static string $EXTN_PATTERNS_FOR_PARSING;
    public static string $EXTN_PATTERNS_FOR_MATCHING;
    protected static string $EXTN_PATTERN;
    protected static string $VALID_PHONE_NUMBER_PATTERN;
    protected static string $MIN_LENGTH_PHONE_NUMBER_PATTERN;
    protected static string $VALID_PHONE_NUMBER;

    /**
     * @var array<string,true>
     */
    public static array $calls = [];

    protected static function createExtnPattern(bool $forParsing): string
    {
        return parent::createExtnPattern($forParsing) . '| poste (\p{Nd}{1,9})';
    }

    public static function isViablePhoneNumber(string $number): bool
    {
        self::$calls[__FUNCTION__] = true;

        return parent::isViablePhoneNumber($number);
    }

    public static function extractPossibleNumber(string $number): string
    {
        self::$calls[__FUNCTION__] = true;

        return parent::extractPossibleNumber($number);
    }

    protected function isPhoneContextValid(?string $phoneContext): bool
    {
        self::$calls[__FUNCTION__] = true;

        return parent::isPhoneContextValid($phoneContext);
    }

    protected function maybeStripExtension(string &$number): string
    {
        self::$calls[__FUNCTION__] = true;

        return parent::maybeStripExtension($number);
    }

    public static function normalizeDigits(string $number, bool $keepNonDigits): string
    {
        self::$calls[__FUNCTION__] = true;

        return parent::normalizeDigits($number, $keepNonDigits);
    }

    public function maybeExtractCountryCode(
        string $number,
        ?PhoneMetadata $defaultRegionMetadata,
        string &$nationalNumber,
        bool $keepRawInput,
        PhoneNumber $phoneNumber,
    ): int {
        self::$calls[__FUNCTION__] = true;

        return parent::maybeExtractCountryCode($number, $defaultRegionMetadata, $nationalNumber, $keepRawInput, $phoneNumber);
    }

    protected function parsePrefixAsIdd(string $iddPattern, string &$number): bool
    {
        self::$calls[__FUNCTION__] = true;

        return parent::parsePrefixAsIdd($iddPattern, $number);
    }

    public function maybeStripNationalPrefixAndCarrierCode(string &$number, PhoneMetadata $metadata, string &$carrierCode): bool
    {
        self::$calls[__FUNCTION__] = true;

        return parent::maybeStripNationalPrefixAndCarrierCode($number, $metadata, $carrierCode);
    }

    protected function testNumberLength(string $number, PhoneMetadata $metadata, PhoneNumberType $type = PhoneNumberType::UNKNOWN): ValidationResult
    {
        self::$calls[__FUNCTION__] = true;

        return parent::testNumberLength($number, $metadata, $type);
    }

    protected function getNumberDescByType(PhoneMetadata $metadata, PhoneNumberType $type): PhoneNumberDesc
    {
        self::$calls[__FUNCTION__] = true;

        return parent::getNumberDescByType($metadata, $type);
    }

    protected function getNumberTypeHelper(string $nationalNumber, PhoneMetadata $metadata): PhoneNumberType
    {
        self::$calls[__FUNCTION__] = true;

        return parent::getNumberTypeHelper($nationalNumber, $metadata);
    }

    protected function isNumberMatchingDesc(string $nationalNumber, ?PhoneNumberDesc $numberDesc): bool
    {
        self::$calls[__FUNCTION__] = true;

        return parent::isNumberMatchingDesc($nationalNumber, $numberDesc);
    }

    public function getRegionCodeForNumber(PhoneNumber $number): ?string
    {
        self::$calls[__FUNCTION__] = true;

        return parent::getRegionCodeForNumber($number);
    }

    protected function getRegionCodeForNumberFromRegionList(PhoneNumber $number, array $regionCodes): ?string
    {
        self::$calls[__FUNCTION__] = true;

        return parent::getRegionCodeForNumberFromRegionList($number, $regionCodes);
    }

    public function isValidNumberForRegion(PhoneNumber $number, ?string $regionCode): bool
    {
        self::$calls[__FUNCTION__] = true;

        return parent::isValidNumberForRegion($number, $regionCode);
    }

    protected function hasValidCountryCallingCode(int $countryCallingCode): bool
    {
        self::$calls[__FUNCTION__] = true;

        return parent::hasValidCountryCallingCode($countryCallingCode);
    }

    public function getRegionCodeForCountryCode(int $countryCallingCode): string
    {
        self::$calls[__FUNCTION__] = true;

        return parent::getRegionCodeForCountryCode($countryCallingCode);
    }

    public function getMetadataForRegion(?string $regionCode): ?PhoneMetadata
    {
        self::$calls[__FUNCTION__] = true;

        return parent::getMetadataForRegion($regionCode);
    }

    protected function prefixNumberWithCountryCallingCode(int $countryCallingCode, PhoneNumberFormat $numberFormat, string &$formattedNumber): void
    {
        self::$calls[__FUNCTION__] = true;

        parent::prefixNumberWithCountryCallingCode($countryCallingCode, $numberFormat, $formattedNumber);
    }

    protected function maybeAppendFormattedExtension(PhoneNumber $number, ?PhoneMetadata $metadata, PhoneNumberFormat $numberFormat, string &$formattedNumber): void
    {
        self::$calls[__FUNCTION__] = true;

        parent::maybeAppendFormattedExtension($number, $metadata, $numberFormat, $formattedNumber);
    }

    protected static function normalizeHelper(string $number, array $normalizationReplacements, bool $removeNonMatches): string
    {
        self::$calls[__FUNCTION__] = true;

        return parent::normalizeHelper($number, $normalizationReplacements, $removeNonMatches);
    }

    public function chooseFormattingPatternForNumber(array $availableFormats, string $nationalNumber): ?NumberFormat
    {
        self::$calls[__FUNCTION__] = true;

        return parent::chooseFormattingPatternForNumber($availableFormats, $nationalNumber);
    }

    public function formatNsnUsingPattern(
        string $nationalNumber,
        NumberFormat $formattingPattern,
        PhoneNumberFormat $numberFormat,
        ?string $carrierCode = null,
    ): string {
        self::$calls[__FUNCTION__] = true;

        return parent::formatNsnUsingPattern($nationalNumber, $formattingPattern, $numberFormat, $carrierCode);
    }
}

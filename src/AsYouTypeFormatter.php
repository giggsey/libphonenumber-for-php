<?php

declare(strict_types=1);

namespace libphonenumber;

use function count;
use function mb_strlen;
use function mb_strrpos;
use function mb_substr;
use function min;
use function preg_match;
use function preg_replace;
use function str_pad;
use function str_starts_with;
use function str_replace;
use function strtoupper;
use function str_ends_with;
use function strlen;
use function strpos;
use function strspn;
use function substr;

/**
 * Class AsYouTypeFormatter
 * A formatter which formats phone numbers as they are entered.
 *
 * An AsYouTypeFormatter instance can be created by invoking PhoneNumberUtil::getAsYouTypeFormatter().
 * After that, digits can be added by invoking inputDigit() on the formatter instance, and the partially
 * formatted phone number will be returned each time a digit is added. clear() can be invoked before
 * formatting a new number.
 * @no-named-arguments
 */
class AsYouTypeFormatter
{
    private string $currentOutput = '';
    private string $formattingTemplate = '';
    /**
     * The pattern from numberFormat that is currently used to create formattingTemplate.
     */
    private string $currentFormattingPattern = '';

    private string $accruedInput = '';

    private string $accruedInputWithoutFormatting = '';
    /**
     * This indicated whether AsYouTypeFormatter is currently doing the formatting
     */
    private bool $ableToFormat = true;

    /**
     * Set to true when users enter their own formatting. AsYouTypeFormatter will do no formatting at
     * all when this is set to true
     */
    private bool $inputHasFormatting = false;

    /**
     * This is set to true when we know the user is entering a full national significant number, since
     * we have either detected a national prefix or an international dialing prefix. When this is
     * true, we will no longer use local formatting patterns.
     */
    private bool $isCompleteNumber = false;

    private bool $isExpectingCountryCallingCode = false;

    private PhoneNumberUtil $phoneUtil;

    private string $defaultCountry;

    private PhoneMetadata $defaultMetadata;
    private PhoneMetadata $currentMetadata;

    /**
     * @var NumberFormat[]
     */
    private array $possibleFormats = [];

    /**
     * The position of a digit upon which inputDigitAndRememberPosition is most recently invoked,
     * as found in the original sequence of characters the user entered.
     */
    private int $originalPosition = 0;

    /**
     * The position of a digit upon which inputDigitAndRememberPosition is most recently invoked,
     * as found in accruedInputWithoutFormatting
     */
    private int $positionToRemember = 0;

    /**
     * This contains anything that has been entered so far preceding the national significant number,
     * and it is formatted (e.g. with space inserted). For example, this can contain IDD, country code,
     * and/or NDD, etc.
     */
    private string $prefixBeforeNationalNumber = '';

    private bool $shouldAddSpaceAfterNationalPrefix = false;

    /**
     * This contains the national prefix that has been extracted. It contains only digits without
     * formatting
     */
    private string $extractedNationalPrefix = '';

    private string $nationalNumber = '';

    private static bool $initialised = false;
    /**
     * Character used when appropriate to separate a prefix, such as a long NDD or a country
     * calling code, from the national number.
     */
    private static string $separatorBeforeNationalNumber = ' ';
    private static PhoneMetadata $emptyMetadata;

    /**
     * A pattern that is used to determine if a numberFormat under availableFormats is eligible
     * to be used by the AYTF. It is eligible when the format element under numberFormat contains
     * groups of the dollar sign followed by a single digit, separated by valid phone number punctuation.
     * This prevents invalid punctuation (such as the star sign in Israeli star numbers) getting
     * into the output of the AYTF. We require that the first group is present in the output pattern to ensure
     * no data is lost while formatting; when we format as you type, this should always be the case.
     */
    private static string $eligibleFormatPattern;

    /**
     * A set of characters that, if found in the national prefix formatting rules, are an indicator
     * to us that we should separate the national prefix from the numbers when formatting.
     */
    private static string $nationalPrefixSeparatorsPattern = '[- ]';

    /**
     * This is the minimum length of national number accrued that is required to trigger the
     * formatter. The first element of the leadingDigitsPattern of each numberFormat contains
     * a regular expression that matches up to this number of digits.
     */
    private static int $minLeadingDigitsLength = 3;

    /**
     * The digits that have not been entered yet will be represented by a \u2008, the punctuation
     * space.
     */
    private static string $digitPattern = "\xE2\x80\x88";

    /**
     * The longest number a pattern accepts and the template made from it, by pattern and format.
     * They do not depend on the number.
     *
     * @var array<string,array<string,array{int,string}>>
     */
    private static array $formattingTemplates = [];


    private static function init(): void
    {
        if (self::$initialised === false) {
            self::$emptyMetadata = new PhoneMetadata();
            self::$emptyMetadata->setInternationalPrefix('NA');

            self::$eligibleFormatPattern = '[' . PhoneNumberUtil::VALID_PUNCTUATION . ']*'
                . '\$1' . '[' . PhoneNumberUtil::VALID_PUNCTUATION . ']*(\$\\d'
                . '[' . PhoneNumberUtil::VALID_PUNCTUATION . ']*)*';

            self::$initialised = true;
        }
    }

    /**
     * Constructs as as-you-type formatter. Should be obtained from PhoneNumberUtil->getAsYouTypeFormatter()
     * @param string $regionCode The country/region where the phone number is being entered
     */
    public function __construct(string $regionCode)
    {
        self::init();

        $this->phoneUtil = PhoneNumberUtil::getInstance();

        $this->defaultCountry = strtoupper($regionCode);
        $this->currentMetadata = $this->getMetadataForRegion($this->defaultCountry);
        $this->defaultMetadata = $this->currentMetadata;
    }

    /**
     * The metadata needed by this class is the same for all regions sharing the same country calling
     * code. Therefore, we return the metadata for the 'main' region for this country calling code.
     */
    private function getMetadataForRegion(string $regionCode): PhoneMetadata
    {
        $countryCallingCode = $this->phoneUtil->getCountryCodeForRegion($regionCode);
        $mainCountry = $this->phoneUtil->getRegionCodeForCountryCode($countryCallingCode);
        $metadata = $this->phoneUtil->getMetadataForRegion($mainCountry);
        // Set to a default instance of the metadata. This allows us to function with an incorrect
        // region code, even if the formatting only works for numbers specified with "+".
        return $metadata ?? self::$emptyMetadata;
    }

    /**
     * Returns true if a new template is created as opposed to reusing the existing template.
     */
    private function maybeCreateNewTemplate(): bool
    {
        // When there are multiple available formats, the formatter uses the first format where a
        // formatting template could be created.
        foreach ($this->possibleFormats as $key => $numberFormat) {
            $pattern = $numberFormat->getPattern();
            if ($this->currentFormattingPattern === $pattern) {
                return false;
            }
            if ($this->createFormattingTemplate($numberFormat)) {
                $this->currentFormattingPattern = $pattern;
                $this->shouldAddSpaceAfterNationalPrefix = Matcher::isFound(
                    self::$nationalPrefixSeparatorsPattern,
                    $numberFormat->getNationalPrefixFormattingRule()
                );
                return true;
            }

            // Remove the current number format from $this->possibleFormats
            unset($this->possibleFormats[$key]);
        }
        $this->ableToFormat = false;
        return false;
    }

    private function getAvailableFormats(string $leadingDigits): void
    {
        // First decide whether we should use international or national number rules.
        $isInternationalNumber = $this->isCompleteNumber && $this->extractedNationalPrefix === '';

        $formatList = ($isInternationalNumber && $this->currentMetadata->intlNumberFormatSize() > 0)
            ? $this->currentMetadata->intlNumberFormats()
            : $this->currentMetadata->numberFormats();

        foreach ($formatList as $format) {
            // Discard a few formats that we know are not relevant based on the presence of the national
            // prefix.
            if ($this->extractedNationalPrefix !== ''
                && PhoneNumberUtil::formattingRuleHasFirstGroupOnly(
                    $format->getNationalPrefixFormattingRule()
                )
                && !$format->getNationalPrefixOptionalWhenFormatting()
                && !$format->hasDomesticCarrierCodeFormattingRule()) {
                // If it is a national number that had a national prefix, any rules that aren't valid with a
                // national prefix should be excluded. A rule that has a carrier-code formatting rule is
                // kept since the national prefix might actually be an extracted carrier code - we don't
                // distinguish between these when extracting it in the AYTF.
                continue;
            }

            if ($this->extractedNationalPrefix === ''
                && !$this->isCompleteNumber
                && !PhoneNumberUtil::formattingRuleHasFirstGroupOnly(
                    $format->getNationalPrefixFormattingRule()
                )
                && !$format->getNationalPrefixOptionalWhenFormatting()) {
                // This number was entered without a national prefix, and this formatting rule requires one,
                // so we discard it.
                continue;
            }

            if (Matcher::isMatch(self::$eligibleFormatPattern, $format->getFormat())) {
                $this->possibleFormats[] = $format;
            }
        }
        $this->narrowDownPossibleFormats($leadingDigits);
    }

    private function narrowDownPossibleFormats(string $leadingDigits): void
    {
        $indexOfLeadingDigitsPattern = mb_strlen($leadingDigits, 'UTF-8') - self::$minLeadingDigitsLength;

        foreach ($this->possibleFormats as $key => $format) {
            if ($format->leadingDigitsPatternSize() === 0) {
                // Keep everything that isn't restricted by leading digits.
                continue;
            }
            $lastLeadingDigitsPattern = min($indexOfLeadingDigitsPattern, $format->leadingDigitsPatternSize() - 1);
            $leadingDigitsPattern = $format->getLeadingDigitsPattern($lastLeadingDigitsPattern);
            if (!Matcher::isLookingAt($leadingDigitsPattern, $leadingDigits)) {
                unset($this->possibleFormats[$key]);
            }
        }
    }

    private function createFormattingTemplate(NumberFormat $format): bool
    {
        $numberPattern = $format->getPattern();

        $this->formattingTemplate = '';
        $tempTemplate = $this->getFormattingTemplate($numberPattern, $format->getFormat());
        if ($tempTemplate !== '') {
            $this->formattingTemplate .= $tempTemplate;
            return true;
        }
        return false;
    }

    /**
     * Gets a formatting template which can be used to efficiently format a partial number where
     * digits are added one by one.
     */
    private function getFormattingTemplate(string $numberPattern, string $numberFormat): string
    {
        [$lengthOfAPhoneNumber, $template] = self::$formattingTemplates[$numberPattern][$numberFormat]
            ?? self::createTemplateForPattern($numberPattern, $numberFormat);

        // No formatting template can be created if the number of digits entered entered so far
        // is longer than the maximum the current formatting rule can accommodate.
        if ($lengthOfAPhoneNumber < mb_strlen($this->nationalNumber, 'UTF-8')) {
            return '';
        }

        return $template;
    }

    /**
     * The part of getFormattingTemplate() that is the same for every number, which is kept.
     *
     * @return array{int,string} The length of the longest number the pattern accepts, and the template
     */
    private static function createTemplateForPattern(string $numberPattern, string $numberFormat): array
    {
        // Creates a phone number consisting only of the digit 9 that matches the
        // numberPattern by applying the pattern to the longestPhoneNumber string.
        $longestPhoneNumber = '999999999999999';
        $m = new Matcher($numberPattern, $longestPhoneNumber);
        $m->find();
        $aPhoneNumber = $m->group();
        // Formats the number according to $numberFormat
        $template = preg_replace('/' . $numberPattern . '/' . PhoneNumberUtil::REGEX_FLAGS, $numberFormat, $aPhoneNumber);
        // Replaces each digit with character self::$digitPlattern
        $template = str_replace('9', self::$digitPattern, $template);

        return self::$formattingTemplates[$numberPattern][$numberFormat] = [strlen($aPhoneNumber), $template];
    }

    /**
     * Clears the internal state of the formatter, so it can be reused.
     */
    public function clear(): void
    {
        $this->currentOutput = '';
        $this->accruedInput = '';
        $this->accruedInputWithoutFormatting = '';
        $this->formattingTemplate = '';
        $this->currentFormattingPattern = '';
        $this->prefixBeforeNationalNumber = '';
        $this->extractedNationalPrefix = '';
        $this->nationalNumber = '';
        $this->ableToFormat = true;
        $this->inputHasFormatting = false;
        $this->positionToRemember = 0;
        $this->originalPosition = 0;
        $this->isCompleteNumber = false;
        $this->isExpectingCountryCallingCode = false;
        $this->possibleFormats = [];
        $this->shouldAddSpaceAfterNationalPrefix = false;
        if ($this->currentMetadata !== $this->defaultMetadata) {
            $this->currentMetadata = $this->getMetadataForRegion($this->defaultCountry);
        }
    }

    /**
     * Formats a phone number on-the-fly as each digit is entered.
     *
     * @param string $nextChar the most recently entered digit of a phone number. Formatting characters
     *                         are allowed, but as soon as they are encountered this method formats the number as entered
     *                         and not "as you type" anymore. Full-width and Arabic-Indic digits are accepted. The formatted
     *                         output may show them as ASCII digits.
     * @return string The partially formatted phone number
     */
    public function inputDigit(string $nextChar): string
    {
        $this->currentOutput = $this->inputDigitWithOptionToRememberPosition($nextChar, false);
        return $this->currentOutput;
    }

    /**
     * Same as $this->inputDigit(), but remembers the position where $nextChar is inserted, so
     * that is can be retrieved later by using $this->getRememberedPosition(). The remembered
     * position will be automatically adjusted if additional formatting characters are later
     * inserted/removed in front of $nextChar
     */
    public function inputDigitAndRememberPosition(string $nextChar): string
    {
        $this->currentOutput = $this->inputDigitWithOptionToRememberPosition($nextChar, true);
        return $this->currentOutput;
    }

    private function inputDigitWithOptionToRememberPosition(string $nextChar, bool $rememberPosition): string
    {
        $this->accruedInput .= $nextChar;
        if ($rememberPosition) {
            $this->originalPosition = mb_strlen($this->accruedInput, 'UTF-8');
        }
        // We do formatting on-the-fly only when each character entered is either a digit, or a plus
        // sign (accepted at the start of the number only).
        if (!$this->isDigitOrLeadingPlusSign($nextChar)) {
            $this->ableToFormat = false;
            $this->inputHasFormatting = true;
        } else {
            $nextChar = $this->normalizeAndAccrueDigitsAndPlusSign($nextChar, $rememberPosition);
        }
        if (!$this->ableToFormat) {
            // When we are unable to format because of reasons other than that formatting chars have been
            // entered, it can be due to really long IDDs or NDDs. If that is the case, we might be able
            // to do formatting again after extracting them.
            if ($this->inputHasFormatting) {
                return $this->accruedInput;
            }

            if ($this->attemptToExtractIdd()) {
                if ($this->attemptToExtractCountryCallingCode()) {
                    return $this->attemptToChoosePatternWithPrefixExtracted();
                }
            } elseif ($this->ableToExtractLongerNdd()) {
                // Add an additional space to separate long NDD and national significant number for
                // readability. We don't set shouldAddSpaceAfterNationalPrefix to true, since we don't want
                // this to change later when we choose formatting templates.
                $this->prefixBeforeNationalNumber .= self::$separatorBeforeNationalNumber;
                return $this->attemptToChoosePatternWithPrefixExtracted();
            }
            return $this->accruedInput;
        }

        // We start to attempt to format only when at least MIN_LEADING_DIGITS_LENGTH digits (the plus
        // sign is counted as a digit as well for this purpose) have been entered.
        switch (mb_strlen($this->accruedInputWithoutFormatting, 'UTF-8')) {
            case 0:
            case 1:
            case 2:
                return $this->accruedInput;
                /** @noinspection PhpMissingBreakStatementInspection */
            case 3:
                if ($this->attemptToExtractIdd()) {
                    $this->isExpectingCountryCallingCode = true;
                } else {
                    // No IDD or plus sign is found, might be entering in national format.
                    $this->extractedNationalPrefix = $this->removeNationalPrefixFromNationalNumber();
                    return $this->attemptToChooseFormattingPattern();
                }
                // fall through
                // no break
            default:
                if ($this->isExpectingCountryCallingCode) {
                    if ($this->attemptToExtractCountryCallingCode()) {
                        $this->isExpectingCountryCallingCode = false;
                    }
                    return $this->prefixBeforeNationalNumber . $this->nationalNumber;
                }
                if (count($this->possibleFormats) > 0) {
                    // The formatting patterns are already chosen.
                    $tempNationalNumber = $this->inputDigitHelper($nextChar);
                    // See if the accrued digits can be formatted properly already. If not, use the results
                    // from inputDigitHelper, which does formatting based on the formatting pattern chosen.
                    $formattedNumber = $this->attemptToFormatAccruedDigits();
                    if ($formattedNumber !== '') {
                        return $formattedNumber;
                    }
                    $this->narrowDownPossibleFormats($this->nationalNumber);
                    if ($this->maybeCreateNewTemplate()) {
                        return $this->inputAccruedNationalNumber();
                    }

                    return $this->ableToFormat
                        ? $this->appendNationalNumber($tempNationalNumber)
                        : $this->accruedInput;
                }

                return $this->attemptToChooseFormattingPattern();
        }
    }

    private function attemptToChoosePatternWithPrefixExtracted(): string
    {
        $this->ableToFormat = true;
        $this->isExpectingCountryCallingCode = false;
        $this->possibleFormats = [];
        $this->formattingTemplate = '';
        $this->currentFormattingPattern = '';
        return $this->attemptToChooseFormattingPattern();
    }

    /**
     * @internal
     */
    public function getExtractedNationalPrefix(): string
    {
        return $this->extractedNationalPrefix;
    }

    /**
     * Some national prefixes are a substring of others. If extracting the shorter NDD doesn't result
     * in a number we can format, we try to see if we can extract a longer version here.
     */
    private function ableToExtractLongerNdd(): bool
    {
        if ($this->extractedNationalPrefix !== '') {
            // Put the extracted NDD back to the national number before attempting to extract a new NDD.
            $this->nationalNumber = $this->extractedNationalPrefix . $this->nationalNumber;
            // Remove the previously extracted NDD from prefixBeforeNationalNumber. We cannot simply set
            // it to empty string because people sometimes incorrectly enter national prefix after the
            // country code, e.g. +44 (0)20-1234-5678.
            $indexOfPreviousNdd = mb_strrpos($this->prefixBeforeNationalNumber, $this->extractedNationalPrefix, 0, 'UTF-8');
            $this->prefixBeforeNationalNumber = mb_substr(str_pad($this->prefixBeforeNationalNumber, (int) $indexOfPreviousNdd), 0, (int) $indexOfPreviousNdd, 'UTF-8');
        }
        return ($this->extractedNationalPrefix !== $this->removeNationalPrefixFromNationalNumber());
    }

    private function isDigitOrLeadingPlusSign(string $nextChar): bool
    {
        // An ASCII digit needs no regular expression. Java takes one UTF-16 code unit at a time. It
        // finds no digit in the two halves of a character from outside the Basic Multilingual
        // Plane, which takes four bytes in UTF-8.
        return self::isAsciiDigit($nextChar)
            || (strlen($nextChar) < 4 && preg_match('/' . PhoneNumberUtil::DIGITS . '/' . PhoneNumberUtil::REGEX_FLAGS, $nextChar) === 1)
            || (mb_strlen($this->accruedInput, 'UTF-8') === 1 && Matcher::isMatch(PhoneNumberUtil::PLUS_CHARS_PATTERN, $nextChar));
    }

    /**
     * Whether what was typed is an ASCII digit: what ctype_digit() answers for it. composer.json
     * does not require the ctype extension, so this asks with functions that every PHP has.
     * PhoneNumberUtil calls ctype_digit() where it exists, to be quick for every number. One typed
     * character is not worth that.
     */
    private static function isAsciiDigit(string $char): bool
    {
        return $char !== '' && strspn($char, '0123456789') === strlen($char);
    }

    /**
     * Checks to see if there is an exact pattern match for these digits. If so, we should use this
     * instead of any other formatting template whose leadingDigitsPattern also matches the input.
     */
    public function attemptToFormatAccruedDigits(): string
    {
        foreach ($this->possibleFormats as $numberFormat) {
            // Most formats do not match until the number is complete, so only test here.
            if (Matcher::isMatch($numberFormat->getPattern(), $this->nationalNumber)) {
                $m = new Matcher($numberFormat->getPattern(), $this->nationalNumber);
                $this->shouldAddSpaceAfterNationalPrefix = Matcher::isFound(
                    self::$nationalPrefixSeparatorsPattern,
                    $numberFormat->getNationalPrefixFormattingRule()
                );
                $formattedNumber = $m->replaceAll($numberFormat->getFormat());
                // Check that we did not remove nor add any extra digits when we matched
                // this formatting pattern. This usually happens after we entered the last
                // digit during AYTF. Eg: In case of MX, we swallow mobile token (1) when
                // formatted but AYTF should retain all the number entered and not change
                // in order to match a format (of same leading digits and length) display
                // in that way.
                $fullOutput = $this->appendNationalNumber($formattedNumber);
                $formattedNumberDigitsOnly = PhoneNumberUtil::normalizeDiallableCharsOnly($fullOutput);

                if ($formattedNumberDigitsOnly === $this->accruedInputWithoutFormatting) {
                    // If it's the same (i.e entered number and format is same), then it's
                    // safe to return this in formatted number as nothing is lost / added.
                    return $fullOutput;
                }
            }
        }
        return '';
    }

    /**
     * returns the current position in the partially formatted phone number of the character which was
     * previously passed in as a parameter of $this->inputDigitAndRememberPosition().
     */
    public function getRememberedPosition(): int
    {
        if (!$this->ableToFormat) {
            return $this->originalPosition;
        }

        $accruedInputIndex = 0;
        $currentOutputIndex = 0;
        $currentOutputLength = mb_strlen($this->currentOutput, 'UTF-8');
        while ($accruedInputIndex < $this->positionToRemember && $currentOutputIndex < $currentOutputLength) {
            if (mb_substr($this->accruedInputWithoutFormatting, $accruedInputIndex, 1, 'UTF-8') === mb_substr($this->currentOutput, $currentOutputIndex, 1, 'UTF-8')) {
                $accruedInputIndex++;
            }
            $currentOutputIndex++;
        }
        return $currentOutputIndex;
    }

    /**
     * Combines the national number with any prefix (IDD/+ and country code or national prefix) that
     * was collected. A space will be inserted between them if the current formatting template
     * indicates this to be suitable.
     */
    private function appendNationalNumber(string $nationalNumber): string
    {
        // The prefix only has ASCII characters, so its last byte is its last character.
        if ($this->shouldAddSpaceAfterNationalPrefix && $this->prefixBeforeNationalNumber !== ''
            && !str_ends_with($this->prefixBeforeNationalNumber, self::$separatorBeforeNationalNumber)
        ) {
            // We want to add a space after the national prefix if the national prefix formatting rule
            // indicates that this would normally be done, with the exception of the case where we already
            // appended a space because the NDD was surprisingly long.
            return $this->prefixBeforeNationalNumber . self::$separatorBeforeNationalNumber . $nationalNumber;
        }

        return $this->prefixBeforeNationalNumber . $nationalNumber;
    }

    /**
     * Attempts to set the formatting template and returns a string which contains the formatted
     * version of the digits entered so far.
     */
    private function attemptToChooseFormattingPattern(): string
    {
        // We start to attempt to format only when at least MIN_LEADING_DIGITS_LENGTH digits of national
        // number (excluding national prefix) have been entered.
        if (mb_strlen($this->nationalNumber, 'UTF-8') >= self::$minLeadingDigitsLength) {
            $this->getAvailableFormats($this->nationalNumber);
            // See if the accrued digits can be formatted properly already.
            $formattedNumber = $this->attemptToFormatAccruedDigits();
            if ($formattedNumber !== '') {
                return $formattedNumber;
            }
            return $this->maybeCreateNewTemplate() ? $this->inputAccruedNationalNumber() : $this->accruedInput;
        }

        return $this->appendNationalNumber($this->nationalNumber);
    }

    /**
     * Invokes inputDigitHelper on each digit of the national number accrued, and returns a formatted
     * string in the end
     */
    private function inputAccruedNationalNumber(): string
    {
        if ($this->nationalNumber !== '') {
            $tempNationalNumber = '';
            foreach (mb_str_split($this->nationalNumber, 1, 'UTF-8') as $digit) {
                $tempNationalNumber = $this->inputDigitHelper($digit);
            }
            return $this->ableToFormat ? $this->appendNationalNumber($tempNationalNumber) : $this->accruedInput;
        }

        return $this->prefixBeforeNationalNumber;
    }

    /**
     * Returns true if the current country is a NANPA country and the national number beings with
     * the national prefix
     */
    private function isNanpaNumberWithNationalPrefix(): bool
    {
        // For NANPA numbers beginning with 1[2-9], treat the 1 as the national prefix. The reason is
        // that national significant numbers in NANPA always start with [2-9] after the national prefix.
        // Numbers beginning with 1[01] can only be short/emergency numbers, which don't need the
        // national prefix.
        return ($this->currentMetadata->getCountryCode() === 1) && (str_starts_with($this->nationalNumber, '1'))
            && (mb_substr($this->nationalNumber, 1, 1, 'UTF-8') !== '0') && (mb_substr($this->nationalNumber, 1, 1, 'UTF-8') !== '1');
    }

    /**
     * Returns the national prefix extracted, or an empty string if it is not present.
     */
    private function removeNationalPrefixFromNationalNumber(): string
    {
        $startOfNationalNumber = 0;
        if ($this->isNanpaNumberWithNationalPrefix()) {
            $startOfNationalNumber = 1;
            $this->prefixBeforeNationalNumber .= '1' . self::$separatorBeforeNationalNumber;
            $this->isCompleteNumber = true;
        } elseif ($this->currentMetadata->hasNationalPrefixForParsing()) {
            $m = new Matcher($this->currentMetadata->getNationalPrefixForParsing(), $this->nationalNumber);
            // Since some national prefix patterns are entirely optional, check that a national prefix
            // could actually be extracted.
            if ($m->lookingAt() && $m->end() > 0) {
                // When the national prefix is detected, we use international formatting rules instead of
                // national ones, because national formatting rules could contain local formatting rules
                // for numbers entered without area code.
                $this->isCompleteNumber = true;
                $startOfNationalNumber = $m->end();
                $this->prefixBeforeNationalNumber .= mb_substr($this->nationalNumber, 0, $startOfNationalNumber, 'UTF-8');
            }
        }
        $nationalPrefix = mb_substr($this->nationalNumber, 0, $startOfNationalNumber, 'UTF-8');
        $this->nationalNumber = mb_substr($this->nationalNumber, $startOfNationalNumber, null, 'UTF-8');
        return $nationalPrefix;
    }

    /**
     * Extracts IDD and plus sign to $this->prefixBeforeNationalNumber when they are available, and places
     * the remaining input into $this->nationalNumber.
     * @return bool true when $this->accruedInputWithoutFormatting begins with the plus sign or valid IDD
     *              for $this->defaultCountry.
     */
    private function attemptToExtractIdd(): bool
    {
        $internationalPrefix = '\\' . PhoneNumberUtil::PLUS_SIGN . '|' . $this->currentMetadata->getInternationalPrefix();
        $iddMatcher = Matcher::createIfLookingAt($internationalPrefix, $this->accruedInputWithoutFormatting);

        if ($iddMatcher !== null) {
            $this->isCompleteNumber = true;
            $startOfCountryCallingCode = $iddMatcher->end();
            $this->nationalNumber = mb_substr($this->accruedInputWithoutFormatting, $startOfCountryCallingCode, null, 'UTF-8');
            $this->prefixBeforeNationalNumber = mb_substr($this->accruedInputWithoutFormatting, 0, $startOfCountryCallingCode, 'UTF-8');
            if (!str_starts_with($this->accruedInputWithoutFormatting, PhoneNumberUtil::PLUS_SIGN)) {
                $this->prefixBeforeNationalNumber .= self::$separatorBeforeNationalNumber;
            }
            return true;
        }
        return false;
    }

    /**
     * Extracts the country calling code from the beginning of $this->nationalNumber to
     * $this->prefixBeforeNationalNumber when they are available, and places the remaining input
     * into $this->>nationalNumber.
     * @return bool true when a valid country calling code can be found
     */
    private function attemptToExtractCountryCallingCode(): bool
    {
        if ($this->nationalNumber === '') {
            return false;
        }
        $numberWithoutCountryCallingCode = '';
        $countryCode = $this->phoneUtil->extractCountryCode($this->nationalNumber, $numberWithoutCountryCallingCode);
        if ($countryCode === 0) {
            return false;
        }
        $this->nationalNumber = $numberWithoutCountryCallingCode;
        $newRegionCode = $this->phoneUtil->getRegionCodeForCountryCode($countryCode);
        if (PhoneNumberUtil::REGION_CODE_FOR_NON_GEO_ENTITY === $newRegionCode) {
            $this->currentMetadata = $this->phoneUtil->getMetadataForNonGeographicalRegion($countryCode);
        } elseif ($newRegionCode !== $this->defaultCountry) {
            $this->currentMetadata = $this->getMetadataForRegion($newRegionCode);
        }
        $countryCodeString = (string) $countryCode;
        $this->prefixBeforeNationalNumber .= $countryCodeString . self::$separatorBeforeNationalNumber;
        // When we have successfully extracted the IDD, the previously extracted NDD should be cleared
        // because it is no longer valid.
        $this->extractedNationalPrefix = '';
        return true;
    }

    /**
     * Accrues digits and the plus sign to $this->accruedInputWithoutFormatting for later use. If
     * $nextChar contains a digit in non-ASCII format (e.g. the full-width version of digits), it
     * is first normalized to the ASCII version. The return value is $nextChar itself, or its
     * normalized version, if $nextChar is a digit in non-ASCII format. This method assumes its
     * input is either a digit or the plus sign.
     */
    private function normalizeAndAccrueDigitsAndPlusSign(string $nextChar, bool $rememberPosition): string
    {
        if ($nextChar === PhoneNumberUtil::PLUS_SIGN) {
            $normalizedChar = $nextChar;
            $this->accruedInputWithoutFormatting .= $nextChar;
        } else {
            // ASCII digits stay as they are.
            $normalizedChar = self::isAsciiDigit($nextChar) ? $nextChar : PhoneNumberUtil::normalizeDigits($nextChar, true);
            $this->accruedInputWithoutFormatting .= $normalizedChar;
            $this->nationalNumber .= $normalizedChar;
        }
        if ($rememberPosition) {
            $this->positionToRemember = mb_strlen($this->accruedInputWithoutFormatting, 'UTF-8');
        }
        return $normalizedChar;
    }

    private function inputDigitHelper(string $nextChar): string
    {
        // Note that formattingTemplate is not guaranteed to have a value, it could be empty, e.g.
        // when the next digit is entered after extracting an IDD or NDD.
        // The digits go in from left to right, so the next one takes the place of the first placeholder.
        $position = strpos($this->formattingTemplate, self::$digitPattern);
        if ($position !== false) {
            $beforeTheDigit = substr($this->formattingTemplate, 0, $position);
            $this->formattingTemplate = $beforeTheDigit . $nextChar . substr($this->formattingTemplate, $position + strlen(self::$digitPattern));
            // A caller can pass more than one character. Then only the first one is shown for now.
            return $beforeTheDigit . mb_substr($nextChar, 0, 1, 'UTF-8');
        }

        if (count($this->possibleFormats) === 1 && $this->formattingTemplate !== '') {
            // More digits are entered than we could handle, and there are no other valid patterns to
            // try. When formattingTemplate is empty (e.g. after extracting a prefix and returning
            // early on an exact match), leave ableToFormat true so the caller can match or build a
            // template for the remaining pattern.
            $this->ableToFormat = false;
        } // else, we just reset the formatting pattern.
        $this->currentFormattingPattern = '';
        return $this->accruedInput;
    }
}

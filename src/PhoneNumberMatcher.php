<?php

declare(strict_types=1);

namespace libphonenumber;

use libphonenumber\Leniency\AbstractLeniency;
use Closure;
use InvalidArgumentException;
use Iterator;
use RuntimeException;

use function array_pop;
use function count;
use function end;
use function explode;
use function in_array;
use function is_numeric;
use function mb_scrub;
use function mb_strlen;
use function mb_substr;
use function preg_match;
use function preg_split;
use function str_contains;
use function str_ends_with;
use function str_starts_with;
use function ord;
use function preg_last_error_msg;
use function strlen;
use function strpos;
use function substr;

/**
 * A class that finds and extracts telephone numbers from $text.
 * Instances can be created using PhoneNumberUtil::findNumbers()
 *
 * Vanity numbers (phone numbers using alphabetic digits such as '1-800-SIX-FLAGS' are
 * not found.
 *
 * @package libphonenumber
 * @no-named-arguments
 * @implements Iterator<int,PhoneNumberMatch|null>
 */
class PhoneNumberMatcher implements Iterator
{
    protected static bool $initialized = false;

    /**
     * The phone number pattern used by $this->find(), similar to
     * PhoneNumberUtil::VALID_PHONE_NUMBER, but with the following differences:
     * <ul>
     *   <li>All captures are limited in order to place an upper bound to the text matched by the
     *       pattern.
     * <ul>
     *   <li>Leading punctuation / plus signs are limited.
     *   <li>Consecutive occurrences of punctuation are limited.
     *   <li>Number of digits is limited.
     * </ul>
     *   <li>No whitespace is allowed at the start or end.
     *   <li>No alpha digits (vanity numbers such as 1-800-SIX-FLAGS) are currently supported.
     * </ul>
     */
    protected static string $pattern;

    /**
     * Matches strings that look like publication pages. Example:
     * <pre>Computing Complete Answers to Queries in the Presence of Limited Access Patterns.
     * Chen Li. VLDB J. 12(3): 211-227 (2003).</pre>
     *
     * The string "211-227 (2003)" is not a telephone number.
     *
     * This pattern and the ones below use [0-9] because \d also matches the digits of other scripts
     * here, while it matches ASCII digits only in Java.
     */
    protected static string $pubPages = '[0-9]{1,5}-+[0-9]{1,5}[ \\t\\n\\x0B\\f\\r]{0,4}\\([0-9]{1,4}';

    /**
     * Matches strings that look like dates using "/" as a separator. Examples 3/10/2011, 31/10/2011 or
     * 08/31/95.
     */
    protected static string $slashSeparatedDates = '(?:(?:[0-3]?[0-9]/[01]?[0-9])|(?:[01]?[0-9]/[0-3]?[0-9]))/(?:[12][0-9])?[0-9]{2}';

    /**
     * Matches timestamps. Examples: "2012-01-02 08:00". Note that the reg-ex does not include the
     * trailing ":\d\d" -- that is covered by timeStampsSuffix.
     */
    protected static string $timeStamps = '[12][0-9]{3}[-/]?[01][0-9][-/]?[0-3][0-9] +[0-2][0-9]$';
    protected static string $timeStampsSuffix = ':[0-5][0-9]';

    /**
     * Pattern to check that brackets match. Opening brackets should be closed within a phone number.
     * This also checks that there is something inside the brackets. Having no brackets at all is also
     * fine.
     */
    protected static string $matchingBrackets;

    /**
     * Patterns used to extract phone numbers from a larger phone-number-like pattern. These are
     * ordered according to specificity. For example, white-space is last since that is frequently
     * used in numbers, not just to separate two numbers. We have separate patterns since we don't
     * want to break up the phone-number-like text on more than one different kind of symbol at one
     * time, although symbols of the same type (e.g. space) can be safely grouped together.
     *
     * Note that if there is a match, we will always check any text found up to the first match as
     * well.
     *
     * @var string[]
     */
    protected static array $innerMatches = [];

    /**
     * Punctuation that may be at the start of a phone number - brackets and plus signs.
     */
    protected static string $leadClass;

    protected static MetadataSourceInterface $metadataSource;

    protected static function init(): void
    {
        static::$metadataSource = new MultiFileMetadataSourceImpl(__NAMESPACE__ . '\data\PhoneNumberAlternateFormats_');

        static::$innerMatches = [
            // Breaks on the slash - e.g. "651-234-2345/332-445-1234"
            '/+(.*)',
            // Note that the bracket here is inside the capturing group, since we consider it part of the
            // phone number. Will match a pattern like "(650) 223 3345 (754) 223 3321".
            '(\\([^(]*)',
            // Breaks on a hyphen - e.g. "12345 - 332-445-1234 is my number."
            // We require a space on either side of the hyphen for it to be considered a separator.
            '(?:\\p{Z}-|-\\p{Z})\\p{Z}*(.+)',
            // Various types of wide hyphens. Note we have decided not to enforce a space here, since it's
            // possible that it's supposed to be used to break two numbers without spaces, and we haven't
            // seen many instances of it used within a number.
            '[‒-―－]\\p{Z}*(.+)',
            // Breaks on a full stop - e.g. "12345. 332-445-1234 is my number."
            '\\.+\\p{Z}*([^.]+)',
            // Breaks on space - e.g. "3324451234 8002341234"
            '\\p{Z}+(\\P{Z}+)',
        ];

        /*
         * Builds the matchingBrackets and pattern regular expressions. The building blocks exist
         * to make the pattern more easily understood.
         */

        $openingParens = "(\\[\xEF\xBC\x88\xEF\xBC\xBB";
        $closingParens = ")\\]\xEF\xBC\x89\xEF\xBC\xBD";
        $nonParens = '[^' . $openingParens . $closingParens . ']';

        // Limit on the number of pairs of brackets in a phone number.
        $bracketPairLimit = static::limit(0, 3);

        /*
         * An opening bracket at the beginning may not be closed, but subsequent ones should be.  It's
         * also possible that the leading bracket was dropped, so we shouldn't be surprised if we see a
         * closing bracket first. We limit the sets of brackets in a phone number to four.
         */
        static::$matchingBrackets =
            '(?:[' . $openingParens . '])?' . '(?:' . $nonParens . '+' . '[' . $closingParens . '])?'
            . $nonParens . '+'
            . '(?:[' . $openingParens . ']' . $nonParens . '+[' . $closingParens . '])' . $bracketPairLimit
            . $nonParens . '*';

        // Limit on the number of leading (plus) characters.
        $leadLimit = static::limit(0, 2);

        // Limit on the number of consecutive punctuation characters.
        $punctuationLimit = static::limit(0, 4);

        /*
         * The maximum number of digits allowed in a digit-separated block. As we allow all digits in a
         * single block, set high enough to accommodate the entire national number and the international
         * country code
         */
        $digitBlockLimit = PhoneNumberUtil::MAX_LENGTH_FOR_NSN + PhoneNumberUtil::MAX_LENGTH_COUNTRY_CODE;

        /*
         * Limit on the number of blocks separated by the punctuation. Uses digitBlockLimit since some
         * formats use spaces to separate each digit
         */
        $blockLimit = static::limit(0, $digitBlockLimit);

        // A punctuation sequence allowing white space
        $punctuation = '[' . PhoneNumberUtil::VALID_PUNCTUATION . ']' . $punctuationLimit;

        // A digits block without punctuation.
        $digitSequence = '\\p{Nd}' . static::limit(1, $digitBlockLimit);


        $leadClassChars = $openingParens . PhoneNumberUtil::PLUS_CHARS;
        $leadClass = '[' . $leadClassChars . ']';
        static::$leadClass = $leadClass;

        // Phone number pattern allowing optional punctuation.
        static::$pattern = '(?:' . $leadClass . $punctuation . ')' . $leadLimit
            . $digitSequence . '(?:' . $punctuation . $digitSequence . ')' . $blockLimit
            . '(?:' . PhoneNumberUtil::$EXTN_PATTERNS_FOR_MATCHING . ')?';

        static::$initialized = true;
    }

    /**
     * Helper function to generate regular expression with an upper and lower limit.
     */
    protected static function limit(int $lower, int $upper): string
    {
        if (($lower < 0) || ($upper <= 0) || ($upper < $lower)) {
            throw new InvalidArgumentException();
        }

        return '{' . $lower . ',' . $upper . '}';
    }

    /**
     * The region (country) to assume for phone numbers without an international prefix, possibly
     * null.
     */
    protected ?string $preferredRegion;

    /**
     * The degrees of validation requested.
     */
    protected AbstractLeniency $leniency;

    /**
     * The text to search, as UTF-8.
     */
    protected readonly string $text;

    /**
     * The maximum number of retires after matching an invalid number.
     */
    protected int $maxTries;

    /**
     * The value of $maxTries to go back to in rewind().
     */
    private readonly int $initialMaxTries;

    /**
     * One of:
     *  - NOT_READY
     *  - READY
     *  - DONE
     */
    protected string $state = 'NOT_READY';

    /**
     * The last successful match, null unless $this->state = READY
     */
    protected ?PhoneNumberMatch $lastMatch = null;

    /**
     * The next index to start searching at. Undefined when $this->state = DONE
     */
    protected int $searchIndex = 0;

    /**
     * The same position as $searchIndex, as a byte offset into the text.
     */
    private int $searchByteOffset = 0;

    /**
     * The end of the last match found, as a byte offset into the text.
     */
    private int $matchEndByteOffset = 0;

    /**
     * A known position in the text, as a byte offset and as the character offset that goes with it.
     * See characterOffset().
     */
    private int $knownByteOffset = 0;

    private int $knownCharacterOffset = 0;

    /**
     * Creates a new instance. See the factory methods in PhoneNumberUtil on how to obtain a new instance.
     *
     * @param string|null $country The country to assume for phone numbers not written in international format.
     *                             (with a leading plus, or with the international dialling prefix of the specified region).
     *                             May be null, or "ZZ" if only numbers with a leading plus should be considered.
     * @param AbstractLeniency $leniency The leniency to use when evaluating candidate phone numbers
     * @param int $maxTries The maximum number of invalid numbers to try before giving up on the text.
     *                      This is to cover degenerate cases where the text has a lot of false positives in it. Must be >= 0
     * @throws InvalidArgumentException
     * @internal @see PhoneNumberUtil::findNumbers() instead
     */
    public function __construct(
        protected readonly PhoneNumberUtil $phoneUtil,
        string $text,
        ?string $country,
        AbstractLeniency $leniency,
        int $maxTries,
    ) {
        if ($maxTries < 0) {
            throw new InvalidArgumentException();
        }
        // Clean a text that is not valid UTF-8 once, with each malformed sequence replaced by "?".
        // Searching it as it is would find nothing. See Matcher::searchSubject().
        $this->text = preg_match('//u', $text) === 1 ? $text : mb_scrub($text, 'UTF-8');
        $this->preferredRegion = $country;
        $this->leniency = $leniency;
        $this->maxTries = $maxTries;
        $this->initialMaxTries = $maxTries;

        if (static::$initialized === false) {
            static::init();
        }
    }

    /**
     * Attempts to find the next subsequence in the searched sequence on or after {@code searchIndex}
     * that represents a phone number. Returns the next match, null if none was found.
     *
     * @param int $index The search index to start searching at, as a byte offset into the text
     * @return PhoneNumberMatch|null The Phone Number Match found, null if none can be found
     * @internal
     */
    protected function find(int $index): ?PhoneNumberMatch
    {
        $matcher = new Matcher(static::$pattern, $this->text);
        while (($this->maxTries > 0) && $matcher->findFromByteOffset($index)) {
            $start = (int) $matcher->startByteOffset();
            $candidate = substr($this->text, $start, (int) $matcher->endByteOffset() - $start);

            // Check for extra numbers at the end.
            // TODO: This is the place to start when trying to support extraction of multiple phone number
            // from split notations (+41 49 123 45 67 / 68).
            $candidate = static::trimAfterFirstMatch(PhoneNumberUtil::SECOND_NUMBER_START_PATTERN, $candidate);

            $match = $this->extractMatch($candidate, $start);
            if ($match !== null) {
                return $match;
            }

            $index = $start + strlen($candidate);
            $this->maxTries--;
        }
        return null;
    }

    /**
     * Trims away any characters after the first match of $pattern in $candidate,
     * returning the trimmed version.
     */
    protected static function trimAfterFirstMatch(string $pattern, string $candidate): string
    {
        $trailingCharsMatcher = new Matcher($pattern, $candidate);
        if ($trailingCharsMatcher->find()) {
            $startChar = $trailingCharsMatcher->start();
            $candidate = mb_substr($candidate, 0, $startChar, 'UTF-8');
        }
        return $candidate;
    }

    /**
     * Helper method to determine if a character is a Latin-script letter or not. For our purposes,
     * combining marks should also return true since we assume they have been added to a preceding
     * Latin character.
     *
     * @internal
     */
    public static function isLatinLetter(string $letter): bool
    {
        // Combining marks are a subset of non-spacing-mark.
        if (preg_match('/\p{L}/u', $letter) !== 1 && preg_match('/\p{Mn}/u', $letter) !== 1) {
            return false;
        }

        // The Unicode blocks from Basic Latin to Latin Extended-B, Combining Diacritical Marks and
        // Latin Extended Additional.
        return preg_match('/[\x{0000}-\x{024F}\x{0300}-\x{036F}\x{1E00}-\x{1EFF}]/u', $letter) === 1;
    }

    protected static function isInvalidPunctuationSymbol(string $character): bool
    {
        return $character === '%' || preg_match('/\p{Sc}/u', $character) === 1;
    }

    /**
     * Attempts to extract a match from a $candidate.
     *
     * @param string $candidate The candidate text that might contain a phone number
     * @param int $offset The offset of $candidate within $this->text, in bytes
     * @return PhoneNumberMatch|null The match found, null if none can be found
     * @internal
     */
    protected function extractMatch(string $candidate, int $offset): ?PhoneNumberMatch
    {
        // Skip a match that is more likely to be a date.
        if (Matcher::isFound(static::$slashSeparatedDates, $candidate)) {
            return null;
        }

        // Skip potential time-stamps.
        if (Matcher::isFound(static::$timeStamps, $candidate)) {
            // The suffix is ASCII only, so three bytes are enough to look at.
            $followingText = substr($this->text, $offset + strlen($candidate), 3);
            if (Matcher::isLookingAt(static::$timeStampsSuffix, $followingText)) {
                return null;
            }
        }

        // Try to come up with a valid match given the entire candidate.
        $match = $this->parseAndVerify($candidate, $offset);
        return $match ?? $this->extractInnerMatch($candidate, $offset);
    }

    /**
     * Attempts to extract a match from $candidate if the whole candidate does not qualify as a
     * match.
     *
     * @param string $candidate The candidate text that might contact a phone number
     * @param int $offset The current offset of $candidate within $this->text, in bytes
     * @return PhoneNumberMatch|null The match found, null if none can be found
     * @internal
     */
    protected function extractInnerMatch(string $candidate, int $offset): ?PhoneNumberMatch
    {
        foreach (static::$innerMatches as $possibleInnerMatch) {
            $groupMatcher = new Matcher($possibleInnerMatch, $candidate);
            $isFirstMatch = true;

            while ($groupMatcher->find() && $this->maxTries > 0) {
                if ($isFirstMatch) {
                    // We should handle any group before this one too.
                    $group = static::trimAfterFirstMatch(
                        PhoneNumberUtil::UNWANTED_END_CHAR_PATTERN,
                        substr($candidate, 0, (int) $groupMatcher->startByteOffset())
                    );

                    $match = $this->parseAndVerify($group, $offset);
                    if ($match !== null) {
                        return $match;
                    }
                    $this->maxTries--;
                    $isFirstMatch = false;
                }
                $group = static::trimAfterFirstMatch(
                    PhoneNumberUtil::UNWANTED_END_CHAR_PATTERN,
                    $groupMatcher->group(1)
                );
                $match = $this->parseAndVerify($group, $offset + (int) $groupMatcher->startByteOffset(1));
                if ($match !== null) {
                    return $match;
                }
                $this->maxTries--;
            }
        }
        return null;
    }

    /**
     * Parses a phone number from the $candidate} using PhoneNumberUtil::parse() and
     * verifies it matches the requested leniency. If parsing and verification succeed, a
     * corresponding PhoneNumberMatch is returned, otherwise this method returns null.
     *
     * @param string $candidate The candidate match
     * @param int $offset The offset of $candidate within $this->text, in bytes
     * @return PhoneNumberMatch|null The parsed and validated phone number match, or null
     * @internal
     */
    protected function parseAndVerify(string $candidate, int $offset): ?PhoneNumberMatch
    {
        try {
            // Check the candidate doesn't contain any formatting which would indicate that it really
            // isn't a phone number
            if (!Matcher::isMatch(static::$matchingBrackets, $candidate) || Matcher::isFound(static::$pubPages, $candidate)) {
                return null;
            }

            // If leniency is set to VALID or stricter, we also want to skip numbers that are surrounded
            // by Latin alphabetic characters, to skip cases like abc8005001234 or 8005001234def.
            if ($this->leniency::compareTo(Leniency::VALID()) >= 0) {
                // If the candidate is not at the start of the text, and does not start with phone-number
                // punctuation, check the previous character.
                if ($offset > 0 && !Matcher::isLookingAt(static::$leadClass, $candidate)) {
                    $previousChar = $this->characterBefore($offset);
                    // We return null if it is a latin letter or an invalid punctuation symbol.
                    if (static::isInvalidPunctuationSymbol($previousChar) || static::isLatinLetter($previousChar)) {
                        return null;
                    }
                }
                $lastCharIndex = $offset + strlen($candidate);
                if ($lastCharIndex < strlen($this->text)) {
                    $nextChar = $this->characterAt($lastCharIndex);
                    if (static::isInvalidPunctuationSymbol($nextChar) || static::isLatinLetter($nextChar)) {
                        return null;
                    }
                }
            }

            $number = $this->phoneUtil->parseAndKeepRawInput($candidate, $this->preferredRegion);

            if ($this->leniency::verify($number, $candidate, $this->phoneUtil)) {
                // We used parseAndKeepRawInput to create this number, but for now we don't return the extra
                // values parsed. TODO: stop clearing all values here and switch all users over
                // to using rawInput() rather than the rawString() of PhoneNumberMatch
                $number->clearCountryCodeSource();
                $number->clearRawInput();
                $number->clearPreferredDomesticCarrierCode();
                $this->matchEndByteOffset = $offset + strlen($candidate);

                return new PhoneNumberMatch($this->characterOffset($offset), $candidate, $number);
            }
        } catch (NumberParseException) {
            // ignore and continue
        }
        return null;
    }

    /**
     * Converts a byte offset into the text to a character offset.
     *
     * Only the characters between the last position converted and this one are counted, so
     * converting the offsets of the matches in order takes linear time in total.
     */
    private function characterOffset(int $byteOffset): int
    {
        if ($byteOffset >= $this->knownByteOffset) {
            $characterOffset = $this->knownCharacterOffset
                + mb_strlen(substr($this->text, $this->knownByteOffset, $byteOffset - $this->knownByteOffset), 'UTF-8');
        } else {
            $characterOffset = $this->knownCharacterOffset
                - mb_strlen(substr($this->text, $byteOffset, $this->knownByteOffset - $byteOffset), 'UTF-8');
        }

        $this->knownByteOffset = $byteOffset;
        $this->knownCharacterOffset = $characterOffset;

        return $characterOffset;
    }

    /**
     * The character that starts at the byte offset into the text.
     */
    private function characterAt(int $byteOffset): string
    {
        if (!isset($this->text[$byteOffset])) {
            return '';
        }

        // The text is valid UTF-8, so the first byte of a character tells how many bytes it has. Without
        // the mbstring extension, mb_substr() raises a notice when the string ends inside a character.
        $firstByte = ord($this->text[$byteOffset]);
        $length = match (true) {
            $firstByte < 0x80 => 1,
            $firstByte < 0xE0 => 2,
            $firstByte < 0xF0 => 3,
            default => 4,
        };

        return substr($this->text, $byteOffset, $length);
    }

    /**
     * The character that ends just before the byte offset into the text.
     */
    private function characterBefore(int $byteOffset): string
    {
        // Step back over the continuation bytes (10xxxxxx) to the first byte of the character.
        $start = $byteOffset - 1;
        while ($start > 0 && (ord($this->text[$start]) & 0xC0) === 0x80 && $byteOffset - $start < 4) {
            $start--;
        }

        return substr($this->text, $start, $byteOffset - $start);
    }

    /**
     * @param string[] $formattedNumberGroups
     */
    public static function allNumberGroupsRemainGrouped(
        PhoneNumberUtil $util,
        PhoneNumber     $number,
        string          $normalizedCandidate,
        array $formattedNumberGroups
    ): bool {
        $fromIndex = 0;
        if ($number->getCountryCodeSource() !== CountryCodeSource::FROM_DEFAULT_COUNTRY) {
            // First skip the country code if the normalized candidate contained it.
            $countryCode = (string) $number->getCountryCode();
            $countryCodeIndex = strpos($normalizedCandidate, $countryCode);
            if ($countryCodeIndex !== false) {
                $fromIndex = $countryCodeIndex + strlen($countryCode);
            }
        }

        // Check each group of consecutive digits are not broken into separate groupings in the
        // $normalizedCandidate string.
        foreach ($formattedNumberGroups as $i => $iValue) {
            // Fails if the substring of $normalizedCandidate starting from $fromIndex
            // doesn't contain the consecutive digits in $formattedNumberGroups[$i].
            $fromIndex = strpos($normalizedCandidate, $iValue, $fromIndex);
            if ($fromIndex === false) {
                return false;
            }

            // Moves $fromIndex forward.
            $fromIndex += strlen($iValue);
            if ($i === 0 && $fromIndex < strlen($normalizedCandidate)) {
                // We are at the position right after the NDC. We get the region used for formatting
                // information based on the country code in the phone number, rather than the number itself,
                // as we do not need to distinguish between different countries with the same country
                // calling code and this is faster.
                $region = $util->getRegionCodeForCountryCode($number->getCountryCode() ?? 0);

                if ($util->getNddPrefixForRegion($region, true) !== null
                    && is_numeric($normalizedCandidate[$fromIndex])
                ) {
                    // This means there is no formatting symbol after the NDC. In this case, we only
                    // accept the number if there is no formatting symbol at all in the number, except
                    // for extensions. This is only important for countries with national prefixes.
                    $nationalSignificantNumber = $util->getNationalSignificantNumber($number);
                    return str_starts_with(
                        substr($normalizedCandidate, $fromIndex - strlen($iValue)),
                        $nationalSignificantNumber
                    );
                }
            }
        }
        // The check here makes sure that we haven't mistakenly already used the extension to
        // match the last group of the subscriber number. Note the extension cannot have
        // formatting in-between digits

        if ($number->hasExtension()) {
            return str_contains(substr($normalizedCandidate, $fromIndex), $number->getExtension());
        }

        return true;
    }

    /**
     * @param string[] $formattedNumberGroups
     */
    public static function allNumberGroupsAreExactlyPresent(
        PhoneNumberUtil $util,
        PhoneNumber     $number,
        string          $normalizedCandidate,
        array $formattedNumberGroups
    ): bool {
        $candidateGroups = preg_split(PhoneNumberUtil::NON_DIGITS_PATTERN, $normalizedCandidate);

        if ($candidateGroups === false) {
            throw new RuntimeException('Failed to split candidate into groups: ' . preg_last_error_msg());
        }

        // Java's split() leaves out the empty string at the end, which is there when a "#" follows the extension.
        if (end($candidateGroups) === '') {
            array_pop($candidateGroups);
        }

        // Set this to the last group, skipping it if the number has an extension.
        $candidateNumberGroupIndex = $number->hasExtension() ? count($candidateGroups) - 2 : count($candidateGroups) - 1;

        // First we check if the national significant number is formatted as a block.
        // We use contains and not equals, since the national significant number may be present with
        // a prefix such as a national number prefix, or the country code itself.
        if (count($candidateGroups) === 1
            || str_contains($candidateGroups[$candidateNumberGroupIndex], $util->getNationalSignificantNumber($number))
        ) {
            return true;
        }

        // Starting from the end, go through in reverse, excluding the first group, and check the
        // candidate and number groups are the same.
        for ($formattedNumberGroupIndex = (count($formattedNumberGroups) - 1);
            $formattedNumberGroupIndex > 0 && $candidateNumberGroupIndex >= 0;
            $formattedNumberGroupIndex--, $candidateNumberGroupIndex--) {
            if ($candidateGroups[$candidateNumberGroupIndex] !== $formattedNumberGroups[$formattedNumberGroupIndex]) {
                return false;
            }
        }

        // Now check the first group. There may be a national prefix at the start, so we only check
        // that the candidate group ends with the formatted number group.
        return ($candidateNumberGroupIndex >= 0
            && str_ends_with($candidateGroups[$candidateNumberGroupIndex], $formattedNumberGroups[0]));
    }

    /**
     * Helper method to get the national-number part of a number, formatted without any national
     * prefix, and return it as a set of digit blocks that would be formatted together.
     *
     * @return string[]
     */
    protected static function getNationalNumberGroups(
        PhoneNumberUtil $util,
        PhoneNumber $number,
        ?NumberFormat $formattingPattern = null
    ): array {
        if ($formattingPattern === null) {
            // This will be in the format +CC-DG;ext=EXT where DG represents groups of digits.
            $rfc3966Format = $util->format($number, PhoneNumberFormat::RFC3966);
            // We remove the extension part from the formatted string before splitting it into different
            // groups.
            $endIndex = strpos($rfc3966Format, ';');
            if ($endIndex === false) {
                $endIndex = strlen($rfc3966Format);
            }

            // The country-code will have a '-' following it.
            $startIndex = (int) strpos($rfc3966Format, '-') + 1;
            return explode('-', substr($rfc3966Format, $startIndex, $endIndex - $startIndex));
        }

        // If a format is provided, we format the NSN only, and split that according to the separator.
        $nationalSignificantNumber = $util->getNationalSignificantNumber($number);
        return explode('-', $util->formatNsnUsingPattern(
            $nationalSignificantNumber,
            $formattingPattern,
            PhoneNumberFormat::RFC3966
        ));
    }

    public static function checkNumberGroupingIsValid(
        PhoneNumber     $number,
        string          $candidate,
        PhoneNumberUtil $util,
        Closure        $checker
    ): bool {
        $normalizedCandidate = PhoneNumberUtil::normalizeDigits($candidate, true /* keep non-digits */);
        $formattedNumberGroups = static::getNationalNumberGroups($util, $number);
        if ($checker($util, $number, $normalizedCandidate, $formattedNumberGroups)) {
            return true;
        }

        // If this didn't pass, see if there are any alternative formats that match, and try them instead.
        $alternateFormats = self::getAlternateFormatsForCountry($number->getCountryCode() ?? 0);

        $nationalSignificantNumber = $util->getNationalSignificantNumber($number);
        if ($alternateFormats !== null) {
            foreach ($alternateFormats->numberFormats() as $alternateFormat) {
                if ($alternateFormat->leadingDigitsPatternSize() > 0) {
                    // There is only one leading digits pattern for alternate formats.
                    $pattern = $alternateFormat->getLeadingDigitsPattern(0);

                    if (!Matcher::isLookingAt($pattern, $nationalSignificantNumber)) {
                        // Leading digits don't match; try another one.
                        continue;
                    }
                }

                $formattedNumberGroups = static::getNationalNumberGroups($util, $number, $alternateFormat);
                if ($checker($util, $number, $normalizedCandidate, $formattedNumberGroups)) {
                    return true;
                }
            }
        }
        return false;
    }

    public static function containsMoreThanOneSlashInNationalNumber(PhoneNumber $number, string $candidate): bool
    {
        $firstSlashInBodyIndex = strpos($candidate, '/');
        if ($firstSlashInBodyIndex === false) {
            // No slashes, this is okay
            return false;
        }

        // Now look for a second one.
        $secondSlashInBodyIndex = strpos($candidate, '/', $firstSlashInBodyIndex + 1);
        if ($secondSlashInBodyIndex === false) {
            // Only one slash, this is okay
            return false;
        }

        // If the first slash is after the country calling code, this is permitted
        $candidateHasCountryCode = ($number->getCountryCodeSource() === CountryCodeSource::FROM_NUMBER_WITH_PLUS_SIGN
            || $number->getCountryCodeSource() === CountryCodeSource::FROM_NUMBER_WITHOUT_PLUS_SIGN);

        if ($candidateHasCountryCode
            && PhoneNumberUtil::normalizeDigitsOnly(
                substr($candidate, 0, $firstSlashInBodyIndex)
            ) === (string) $number->getCountryCode()
        ) {
            // Any more slashes and this is illegal
            return (str_contains(substr($candidate, $secondSlashInBodyIndex + 1), '/'));
        }

        return true;
    }

    public static function containsOnlyValidXChars(PhoneNumber $number, string $candidate, PhoneNumberUtil $util): bool
    {
        // The characters 'x' and 'X' can be (1) a carrier code, in which case they always precede the
        // national significant number or (2) an extension sign, in which case they always precede the
        // extension number. We assume a carrier code is more than 1 digit, so the first case has to
        // have more than 1 consecutive 'x' or 'X', whereas the second case can only have exactly 1 'x'
        // or 'X'. We ignore the character if it appears as the last character of the string.
        $candidateLength = strlen($candidate);

        for ($index = 0; $index < $candidateLength - 1; $index++) {
            $charAtIndex = $candidate[$index];
            if ($charAtIndex === 'x' || $charAtIndex === 'X') {
                $charAtNextIndex = $candidate[$index + 1];
                if ($charAtNextIndex === 'x' || $charAtNextIndex === 'X') {
                    // This is the carrier code case, in which the 'X's always precede the national
                    // significant number.
                    $index++;

                    if ($util->isNumberMatch($number, substr($candidate, $index)) !== MatchType::NSN_MATCH) {
                        return false;
                    }
                } elseif (PhoneNumberUtil::normalizeDigitsOnly(substr($candidate, $index)) !== ($number->getExtension() ?? '')) {
                    // This is the extension sign case, in which the 'x' or 'X' should always precede the
                    // extension number
                    return false;
                }
            }
        }
        return true;
    }

    public static function isNationalPrefixPresentIfRequired(PhoneNumber $number, PhoneNumberUtil $util): bool
    {
        // First, check how we deduced the country code. If it was written in international format, then
        // the national prefix is not required.
        if ($number->getCountryCodeSource() !== CountryCodeSource::FROM_DEFAULT_COUNTRY) {
            return true;
        }

        $phoneNumberRegion = $util->getRegionCodeForCountryCode($number->getCountryCode() ?? 0);
        $metadata = $util->getMetadataForRegion($phoneNumberRegion);
        if ($metadata === null) {
            return true;
        }

        // Check if a national prefix should be present when formatting this number.
        $nationalNumber = $util->getNationalSignificantNumber($number);
        $formatRule = $util->chooseFormattingPatternForNumber($metadata->numberFormats(), $nationalNumber);
        // To do this, we check that a national prefix formatting rule was present and that it wasn't
        // just the first-group symbol ($1) with punctuation.
        if (($formatRule !== null) && $formatRule->getNationalPrefixFormattingRule() !== '') {
            if ($formatRule->getNationalPrefixOptionalWhenFormatting()) {
                // The national-prefix is optional in these cases, so we don't need to check if it was
                // present.
                return true;
            }

            if (PhoneNumberUtil::formattingRuleHasFirstGroupOnly($formatRule->getNationalPrefixFormattingRule())) {
                // National Prefix not needed for this number.
                return true;
            }

            // Normalize the remainder.
            $rawInputCopy = PhoneNumberUtil::normalizeDigitsOnly($number->getRawInput() ?? '');
            $rawInput = $rawInputCopy;
            // Check if we found a national prefix and/or carrier code at the start of the raw input, and
            // return the result.
            $carrierCode = '';
            return $util->maybeStripNationalPrefixAndCarrierCode($rawInput, $metadata, $carrierCode);
        }
        return true;
    }

    protected static function getAlternateFormatsForCountry(int $countryCallingCode): ?PhoneMetadata
    {
        $countryCodeSet = AlternateFormatsCountryCodeSet::ALTERNATE_FORMATS_COUNTRY_CODE_SET;

        if (!in_array($countryCallingCode, $countryCodeSet, true)) {
            return null;
        }

        // The grouping checks are public, so they can run before any PhoneNumberMatcher was created.
        if (static::$initialized === false) {
            static::init();
        }

        return static::$metadataSource->getMetadataForNonGeographicalRegion($countryCallingCode);
    }

    public function current(): ?PhoneNumberMatch
    {
        return $this->lastMatch;
    }

    public function next(): void
    {
        $this->lastMatch = $this->find($this->searchByteOffset);

        if (!isset($this->lastMatch)) {
            $this->state = 'DONE';
        } else {
            $this->searchIndex = $this->lastMatch->end();
            $this->searchByteOffset = $this->matchEndByteOffset;
            $this->state = 'READY';
        }
    }

    public function key(): int
    {
        return $this->searchIndex;
    }

    public function valid(): bool
    {
        return $this->state === 'READY';
    }

    public function rewind(): void
    {
        $this->searchIndex = 0;
        $this->searchByteOffset = 0;
        $this->maxTries = $this->initialMaxTries;
        $this->next();
    }
}

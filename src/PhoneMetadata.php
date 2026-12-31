<?php

declare(strict_types=1);

namespace libphonenumber;

use function count;

/**
 * Class PhoneMetadata
 * @package libphonenumber
 * @internal Used internally, and can change at any time
 */
class PhoneMetadata
{
    /**
     * @var string|null
     */
    protected const ID = null;
    /**
     * @var int|null
     */
    protected const COUNTRY_CODE = null;
    /**
     * @var string|null
     */
    protected const LEADING_DIGITS = null;
    /**
     * @var string|null
     */
    protected const NATIONAL_PREFIX = null;
    /**
     * What a generated class keeps for a description that the region has: the pattern, the example
     * number, the possible lengths and the possible lengths of local-only numbers. An empty array
     * is a description without data. The PhoneNumberDesc is made from it when it is first asked
     * for, so loading a region does not build what the request never looks at.
     *
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const GENERAL_DESC = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const MOBILE = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const PREMIUM_RATE = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const FIXED_LINE = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const TOLL_FREE = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const SHARED_COST = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const PERSONAL_NUMBER = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const VOIP = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const PAGER = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const UAN = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const EMERGENCY = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const VOICEMAIL = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const SHORT_CODE = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const STANDARD_RATE = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const CARRIER_SPECIFIC = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const SMS_SERVICES = null;
    /**
     * @var array{?string,?string,int[],int[]}|array{}|null
     */
    protected const NO_INTERNATIONAL_DIALLING = null;
    /**
     * What a generated class keeps for each format, in the order of the fields of NumberFormat:
     * pattern, format, leading digits patterns, national prefix formatting rule, domestic carrier
     * code formatting rule and whether the national prefix is optional when formatting. The last
     * three are null where the metadata does not have them. A format with a national prefix
     * formatting rule has a seventh value: its format with that rule applied.
     *
     * @var list<array{0:string,1:string,2:string[],3:?string,4:?string,5:?bool,6?:string}>
     */
    protected const NUMBER_FORMAT = [];
    /**
     * @var list<array{0:string,1:string,2:string[],3:?string,4:?string,5:?bool,6?:string}>
     */
    protected const INTL_NUMBER_FORMAT = [];
    /**
     * For each length that a number of the region can have, a regular expression that finds the
     * type of such a number with one search. It has the descriptions that
     * PhoneNumberUtil::getNumberTypeHelper() checks one at a time, in the same order, and each one
     * marks the match with the value of its PhoneNumberType. The build works these out. Null where
     * it could not, and then the descriptions are checked one at a time.
     *
     * @var array<int,string>|null
     */
    protected const NUMBER_TYPE_PATTERNS = null;
    /**
     * A regular expression that finds the format for a number with one search. It has the leading
     * digits and the pattern of every format in NUMBER_FORMAT, in the same order, and each one
     * marks the match with its place in that list. The build works it out. Null where it could
     * not, and then the formats are checked one at a time.
     *
     * @var string|null
     */
    protected const NUMBER_FORMAT_CHOICE = null;
    /**
     * The same for INTL_NUMBER_FORMAT.
     *
     * @var string|null
     */
    protected const INTL_NUMBER_FORMAT_CHOICE = null;
    protected ?string $nationalPrefixForParsing = null;
    protected ?string $internationalPrefix = null;
    protected ?string $preferredInternationalPrefix = null;
    protected ?string $nationalPrefixTransformRule = null;
    protected ?string $preferredExtnPrefix = null;
    protected bool $mainCountryForCode = false;
    protected bool $mobileNumberPortableRegion = false;
    protected ?PhoneNumberDesc $generalDesc = null;
    protected ?PhoneNumberDesc $mobile = null;
    protected ?PhoneNumberDesc $premiumRate = null;
    protected ?PhoneNumberDesc $fixedLine = null;
    protected bool $sameMobileAndFixedLinePattern = false;
    /**
     * @var NumberFormat[]
     */
    protected array $numberFormat = [];
    protected ?PhoneNumberDesc $tollFree = null;
    protected ?PhoneNumberDesc $sharedCost = null;
    protected ?PhoneNumberDesc $personalNumber = null;
    protected ?PhoneNumberDesc $voip = null;
    protected ?PhoneNumberDesc $pager = null;
    protected ?PhoneNumberDesc $uan = null;
    protected ?PhoneNumberDesc $emergency = null;
    protected ?PhoneNumberDesc $voicemail = null;
    protected ?PhoneNumberDesc $short_code = null;
    protected ?PhoneNumberDesc $standard_rate = null;
    protected ?PhoneNumberDesc $carrierSpecific = null;
    protected ?PhoneNumberDesc $smsServices = null;
    protected ?PhoneNumberDesc $noInternationalDialling = null;
    /**
     * @var NumberFormat[]
     */
    protected array $intlNumberFormat = [];

    public function isMainCountryForCode(): bool
    {
        return $this->mainCountryForCode;
    }

    public function getMainCountryForCode(): bool
    {
        return $this->mainCountryForCode;
    }

    public function numberFormatSize(): int
    {
        return $this->numberFormat === [] ? count(static::NUMBER_FORMAT) : count($this->numberFormat);
    }

    public function getNumberFormat(int $index): NumberFormat
    {
        return $this->numberFormats()[$index];
    }

    public function intlNumberFormatSize(): int
    {
        return $this->intlNumberFormat === [] ? count(static::INTL_NUMBER_FORMAT) : count($this->intlNumberFormat);
    }

    public function getIntlNumberFormat(int $index): NumberFormat
    {
        return $this->intlNumberFormats()[$index];
    }

    public function hasGeneralDesc(): bool
    {
        return $this->getGeneralDesc() !== null;
    }

    public function getGeneralDesc(): ?PhoneNumberDesc
    {
        return $this->generalDesc ??= self::newDesc(static::GENERAL_DESC);
    }

    /**
     * The national number pattern of the general description, or an empty string if there is none.
     * PhoneNumberUtil reads it here where it needs nothing else of the description, because this
     * does not make the PhoneNumberDesc.
     *
     * @internal
     */
    public function getGeneralNationalNumberPattern(): string
    {
        return $this->generalDesc !== null
            ? $this->generalDesc->getNationalNumberPattern()
            : static::GENERAL_DESC[0] ?? '';
    }

    /**
     * The possible lengths of the general description, the same way.
     *
     * @internal
     * @return int[]
     */
    public function getGeneralPossibleLengths(): array
    {
        if ($this->generalDesc !== null) {
            return $this->generalDesc->getPossibleLength();
        }

        $data = static::GENERAL_DESC;
        if ($data === null) {
            return [];
        }

        // A description without data has the possible length of PhoneNumberDesc::empty().
        return $data === [] ? [-1] : $data[2];
    }

    public function hasFixedLine(): bool
    {
        return $this->getFixedLine() !== null;
    }

    public function getFixedLine(): ?PhoneNumberDesc
    {
        return $this->fixedLine ??= self::newDesc(static::FIXED_LINE);
    }

    public function hasMobile(): bool
    {
        return $this->getMobile() !== null;
    }

    public function getMobile(): ?PhoneNumberDesc
    {
        return $this->mobile ??= self::newDesc(static::MOBILE);
    }

    public function getTollFree(): ?PhoneNumberDesc
    {
        return $this->tollFree ??= self::newDesc(static::TOLL_FREE);
    }

    public function getPremiumRate(): ?PhoneNumberDesc
    {
        return $this->premiumRate ??= self::newDesc(static::PREMIUM_RATE);
    }

    public function getSharedCost(): ?PhoneNumberDesc
    {
        return $this->sharedCost ??= self::newDesc(static::SHARED_COST);
    }

    public function getPersonalNumber(): ?PhoneNumberDesc
    {
        return $this->personalNumber ??= self::newDesc(static::PERSONAL_NUMBER);
    }

    public function getVoip(): ?PhoneNumberDesc
    {
        return $this->voip ??= self::newDesc(static::VOIP);
    }

    public function getPager(): ?PhoneNumberDesc
    {
        return $this->pager ??= self::newDesc(static::PAGER);
    }

    public function getUan(): ?PhoneNumberDesc
    {
        return $this->uan ??= self::newDesc(static::UAN);
    }

    public function hasEmergency(): bool
    {
        return $this->getEmergency() !== null;
    }

    public function getEmergency(): ?PhoneNumberDesc
    {
        return $this->emergency ??= self::newDesc(static::EMERGENCY);
    }

    public function getVoicemail(): ?PhoneNumberDesc
    {
        return $this->voicemail ??= self::newDesc(static::VOICEMAIL);
    }

    public function getShortCode(): ?PhoneNumberDesc
    {
        return $this->short_code ??= self::newDesc(static::SHORT_CODE);
    }


    public function getStandardRate(): ?PhoneNumberDesc
    {
        return $this->standard_rate ??= self::newDesc(static::STANDARD_RATE);
    }

    public function getCarrierSpecific(): ?PhoneNumberDesc
    {
        return $this->carrierSpecific ??= self::newDesc(static::CARRIER_SPECIFIC);
    }

    public function getSmsServices(): ?PhoneNumberDesc
    {
        return $this->smsServices ??= self::newDesc(static::SMS_SERVICES);
    }

    public function getNoInternationalDialling(): ?PhoneNumberDesc
    {
        return $this->noInternationalDialling ??= self::newDesc(static::NO_INTERNATIONAL_DIALLING);
    }


    public function getId(): ?string
    {
        return static::ID;
    }

    public function getCountryCode(): ?int
    {
        return static::COUNTRY_CODE;
    }

    public function getInternationalPrefix(): ?string
    {
        return $this->internationalPrefix;
    }


    public function hasPreferredInternationalPrefix(): bool
    {
        return ($this->preferredInternationalPrefix !== null);
    }

    public function getPreferredInternationalPrefix(): ?string
    {
        return $this->preferredInternationalPrefix;
    }

    public function hasNationalPrefix(): bool
    {
        return static::NATIONAL_PREFIX !== null;
    }

    public function getNationalPrefix(): ?string
    {
        return static::NATIONAL_PREFIX;
    }

    public function hasPreferredExtnPrefix(): bool
    {
        return $this->preferredExtnPrefix !== null;
    }

    public function getPreferredExtnPrefix(): ?string
    {
        return $this->preferredExtnPrefix;
    }

    public function hasNationalPrefixForParsing(): bool
    {
        return $this->nationalPrefixForParsing !== null;
    }

    public function getNationalPrefixForParsing(): ?string
    {
        return $this->nationalPrefixForParsing;
    }

    public function getNationalPrefixTransformRule(): ?string
    {
        return $this->nationalPrefixTransformRule;
    }

    public function getSameMobileAndFixedLinePattern(): bool
    {
        return $this->sameMobileAndFixedLinePattern;
    }

    /**
     * @return NumberFormat[]
     */
    public function numberFormats(): array
    {
        if ($this->numberFormat === [] && static::NUMBER_FORMAT !== []) {
            foreach (static::NUMBER_FORMAT as $data) {
                $this->numberFormat[] = NumberFormat::fromArray($data);
            }
        }

        return $this->numberFormat;
    }

    /**
     * @return NumberFormat[]
     */
    public function intlNumberFormats(): array
    {
        if ($this->intlNumberFormat === [] && static::INTL_NUMBER_FORMAT !== []) {
            foreach (static::INTL_NUMBER_FORMAT as $data) {
                $this->intlNumberFormat[] = NumberFormat::fromArray($data);
            }
        }

        return $this->intlNumberFormat;
    }

    public function hasLeadingDigits(): bool
    {
        return static::LEADING_DIGITS !== null;
    }

    public function getLeadingDigits(): ?string
    {
        return static::LEADING_DIGITS;
    }

    public function isMobileNumberPortableRegion(): bool
    {
        return $this->mobileNumberPortableRegion;
    }

    public function setInternationalPrefix(string $value): static
    {
        $this->internationalPrefix = $value;
        return $this;
    }

    /**
     * The regular expressions that find the type of a number with one search, by the length of
     * the number, or null if the metadata does not have them.
     *
     * @internal
     * @return array<int,string>|null
     */
    public function getNumberTypePatterns(): ?array
    {
        return static::NUMBER_TYPE_PATTERNS;
    }

    /**
     * The regular expression that finds the format for a number with one search, or null if the
     * metadata does not have one, and the data of the formats that it chooses from.
     *
     * @internal
     * @return array{?string,list<array{0:string,1:string,2:string[],3:?string,4:?string,5:?bool,6?:string}>}
     */
    public function getNumberFormatChoice(bool $international): array
    {
        return $international
            ? [static::INTL_NUMBER_FORMAT_CHOICE, static::INTL_NUMBER_FORMAT]
            : [static::NUMBER_FORMAT_CHOICE, static::NUMBER_FORMAT];
    }

    /**
     * @param array{?string,?string,int[],int[]}|array{}|null $data
     */
    private static function newDesc(?array $data): ?PhoneNumberDesc
    {
        if ($data === null) {
            return null;
        }

        return $data === [] ? PhoneNumberDesc::empty() : PhoneNumberDesc::fromArray($data);
    }
}

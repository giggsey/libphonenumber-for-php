<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\PhoneMetadata;
use libphonenumber\PhoneNumberDesc;
use PHPUnit\Framework\TestCase;

class PhoneMetadataTest extends TestCase
{
    /**
     * The generated classes used to make the descriptions in their constructor, and the build still
     * does.
     */
    public function testDescriptionsThatTheConstructorMakes(): void
    {
        $metadata = new class extends PhoneMetadata {
            public function __construct()
            {
                $this->generalDesc = (new PhoneNumberDesc())->setExampleNumber('1');
                $this->fixedLine = (new PhoneNumberDesc())->setExampleNumber('2');
                $this->mobile = (new PhoneNumberDesc())->setExampleNumber('3');
                $this->tollFree = (new PhoneNumberDesc())->setExampleNumber('4');
                $this->premiumRate = (new PhoneNumberDesc())->setExampleNumber('5');
                $this->sharedCost = (new PhoneNumberDesc())->setExampleNumber('6');
                $this->personalNumber = (new PhoneNumberDesc())->setExampleNumber('7');
                $this->voip = (new PhoneNumberDesc())->setExampleNumber('8');
                $this->pager = (new PhoneNumberDesc())->setExampleNumber('9');
                $this->uan = (new PhoneNumberDesc())->setExampleNumber('10');
                $this->emergency = (new PhoneNumberDesc())->setExampleNumber('11');
                $this->voicemail = (new PhoneNumberDesc())->setExampleNumber('12');
                $this->short_code = (new PhoneNumberDesc())->setExampleNumber('13');
                $this->standard_rate = (new PhoneNumberDesc())->setExampleNumber('14');
                $this->carrierSpecific = (new PhoneNumberDesc())->setExampleNumber('15');
                $this->smsServices = (new PhoneNumberDesc())->setExampleNumber('16');
                $this->noInternationalDialling = (new PhoneNumberDesc())->setExampleNumber('17');
            }
        };

        $descriptions = [
            $metadata->getGeneralDesc(),
            $metadata->getFixedLine(),
            $metadata->getMobile(),
            $metadata->getTollFree(),
            $metadata->getPremiumRate(),
            $metadata->getSharedCost(),
            $metadata->getPersonalNumber(),
            $metadata->getVoip(),
            $metadata->getPager(),
            $metadata->getUan(),
            $metadata->getEmergency(),
            $metadata->getVoicemail(),
            $metadata->getShortCode(),
            $metadata->getStandardRate(),
            $metadata->getCarrierSpecific(),
            $metadata->getSmsServices(),
            $metadata->getNoInternationalDialling(),
        ];

        self::assertSame(
            array_map('strval', range(1, 17)),
            array_map(static fn(?PhoneNumberDesc $description) => $description?->getExampleNumber(), $descriptions)
        );
        self::assertTrue($metadata->hasGeneralDesc());
        self::assertTrue($metadata->hasFixedLine());
        self::assertTrue($metadata->hasMobile());
        self::assertTrue($metadata->hasEmergency());
    }

    public function testMetadataWithoutData(): void
    {
        $metadata = new PhoneMetadata();

        self::assertFalse($metadata->hasGeneralDesc());
        self::assertFalse($metadata->hasFixedLine());
        self::assertFalse($metadata->hasMobile());
        self::assertFalse($metadata->hasEmergency());
        self::assertNull($metadata->getVoicemail());
        self::assertSame([], $metadata->numberFormats());
        self::assertSame([], $metadata->intlNumberFormats());
        self::assertNull($metadata->getNumberTypePatterns());
        self::assertSame([null, []], $metadata->getNumberFormatChoice(false));
    }

    public function testDescriptionsAndFormatsAreMadeOnce(): void
    {
        $metadata = new PhoneMetadataWithOtherLookups_GB();

        self::assertNotNull($metadata->getFixedLine());
        self::assertSame($metadata->getFixedLine(), $metadata->getFixedLine());

        $formats = $metadata->numberFormats();
        self::assertCount(2, $formats);
        self::assertSame($formats, $metadata->numberFormats());
        self::assertSame($formats[1], $metadata->getNumberFormat(1));
        self::assertSame(2, $metadata->numberFormatSize());

        $formats = $metadata->intlNumberFormats();
        self::assertCount(2, $formats);
        self::assertSame($formats, $metadata->intlNumberFormats());
        self::assertSame($formats[1], $metadata->getIntlNumberFormat(1));
        self::assertSame(2, $metadata->intlNumberFormatSize());
    }
}

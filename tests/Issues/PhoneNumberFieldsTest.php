<?php

declare(strict_types=1);

namespace libphonenumber\Tests\Issues;

use libphonenumber\CountryCodeSource;
use libphonenumber\NumberFormat;
use libphonenumber\PhoneNumber;
use PHPUnit\Framework\TestCase;

/**
 * Clearing and copying the fields of PhoneNumber and NumberFormat objects.
 */
class PhoneNumberFieldsTest extends TestCase
{
    private function numberWithAllFields(): PhoneNumber
    {
        return (new PhoneNumber())
            ->setCountryCode(39)
            ->setNationalNumber('236618300')
            ->setExtension('12')
            ->setItalianLeadingZero(true)
            ->setNumberOfLeadingZeros(2)
            ->setRawInput('0039 00236618300 x12')
            ->setCountryCodeSource(CountryCodeSource::FROM_NUMBER_WITH_IDD)
            ->setPreferredDomesticCarrierCode('77');
    }

    private function assertHasNoFields(PhoneNumber $number): void
    {
        self::assertFalse($number->hasCountryCode());
        self::assertFalse($number->hasNationalNumber());
        self::assertFalse($number->hasExtension());
        self::assertFalse($number->hasItalianLeadingZero());
        self::assertFalse($number->hasNumberOfLeadingZeros());
        self::assertSame(1, $number->getNumberOfLeadingZeros());
        self::assertFalse($number->hasRawInput());
        self::assertSame(CountryCodeSource::UNSPECIFIED, $number->getCountryCodeSource());
        self::assertFalse($number->hasPreferredDomesticCarrierCode());
    }

    public function testClear(): void
    {
        $this->assertHasNoFields($this->numberWithAllFields()->clear());
    }

    public function testClearEachField(): void
    {
        $this->assertHasNoFields(
            $this->numberWithAllFields()
                ->clearCountryCode()
                ->clearNationalNumber()
                ->clearExtension()
                ->clearItalianLeadingZero()
                ->clearNumberOfLeadingZeros()
                ->clearRawInput()
                ->clearCountryCodeSource()
                ->clearPreferredDomesticCarrierCode()
        );
    }

    public function testMergeFrom(): void
    {
        $number = $this->numberWithAllFields();

        self::assertEquals($number, (new PhoneNumber())->mergeFrom($number));
        self::assertEquals($number, $this->numberWithAllFields()->mergeFrom(new PhoneNumber()));
    }

    public function testMergeNumberFormat(): void
    {
        $format = new NumberFormat();
        self::assertFalse($format->hasPattern());
        self::assertFalse($format->hasFormat());
        self::assertFalse($format->hasNationalPrefixFormattingRule());
        self::assertFalse($format->hasDomesticCarrierCodeFormattingRule());
        self::assertFalse($format->hasNationalPrefixOptionalWhenFormatting());

        $format->setPattern('(\d{2})(\d{4})')
            ->setFormat('$1 $2')
            ->setLeadingDigitsPattern(['2', '23'])
            ->setNationalPrefixFormattingRule('0$1')
            ->setDomesticCarrierCodeFormattingRule('0$CC $1')
            ->setNationalPrefixOptionalWhenFormatting(true);
        self::assertTrue($format->hasPattern());
        self::assertTrue($format->hasNationalPrefixFormattingRule());
        self::assertTrue($format->hasDomesticCarrierCodeFormattingRule());

        self::assertEquals($format, (new NumberFormat())->mergeFrom($format));
    }
}

<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\CountryCodeSource;
use libphonenumber\CountryCodeToRegionCodeMap;
use libphonenumber\data\PhoneNumberMetadata_GB;
use libphonenumber\MetadataSourceInterface;
use libphonenumber\MultiFileMetadataSourceImpl;
use libphonenumber\PhoneMetadata;
use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

use function array_map;
use function escapeshellarg;
use function exec;
use function implode;
use function json_decode;
use function var_export;

use const JSON_THROW_ON_ERROR;
use const PHP_BINARY;

/**
 * A request that handles one phone number spends much of its time in the library on loading the
 * library's classes. This runs the usual steps with a number in a new process and checks which
 * classes that loaded, so that a change which makes every such request load one more does not go
 * unnoticed. If a class that the steps now need is missing from the list, add it.
 */
#[CoversNothing]
class LoadedClassesTest extends TestCase
{
    public function testClassesThatAPlainNumberLoads(): void
    {
        $code = 'require ' . var_export(__DIR__ . '/../../vendor/autoload.php', true) . ';'
            . '$phoneUtil = libphonenumber\PhoneNumberUtil::getInstance();'
            . '$number = $phoneUtil->parse("+442070313000");'
            . '$national = $phoneUtil->parse("020 7031 3000", "GB");'
            . '$results = ['
            . '    $phoneUtil->isValidNumber($number),'
            . '    $phoneUtil->isValidNumber($national),'
            . '    $phoneUtil->format($number, libphonenumber\PhoneNumberFormat::E164),'
            . '    $phoneUtil->format($national, libphonenumber\PhoneNumberFormat::NATIONAL),'
            . '    $phoneUtil->formatOutOfCountryCallingNumber($number, "GB"),'
            . '];'
            . '$classes = array_values(array_filter('
            . '    [...get_declared_classes(), ...get_declared_interfaces()],'
            . '    static fn(string $class) => str_starts_with($class, "libphonenumber\\\\"),'
            . '));'
            . 'sort($classes);'
            . 'echo json_encode([$results, $classes]);';

        $command = [PHP_BINARY, '-d', 'display_errors=stderr', '-r', $code];
        exec(implode(' ', array_map(escapeshellarg(...), $command)), $lines, $exitCode);
        $output = implode('', $lines);

        self::assertSame(0, $exitCode, $output);
        self::assertSame(
            [
                [true, true, '+442070313000', '020 7031 3000', '020 7031 3000'],
                [
                    CountryCodeSource::class,
                    CountryCodeToRegionCodeMap::class,
                    MetadataSourceInterface::class,
                    MultiFileMetadataSourceImpl::class,
                    PhoneMetadata::class,
                    PhoneNumber::class,
                    PhoneNumberFormat::class,
                    PhoneNumberUtil::class,
                    PhoneNumberMetadata_GB::class,
                ],
            ],
            json_decode($output, true, 512, JSON_THROW_ON_ERROR),
        );
    }
}

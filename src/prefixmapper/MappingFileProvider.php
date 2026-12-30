<?php

declare(strict_types=1);

namespace libphonenumber\prefixmapper;

use function strlen;
use function substr;
use function ucfirst;
use function array_fill_keys;

/**
 * A utility which knows the data files that are available for the phone prefix mappers to use.
 * The data files contain mappings from phone number prefixes to text descriptions, and are
 * organized by country calling code and language that the text descriptions are in.
 *
 * Class MappingFileProvider
 * @package libphonenumber\prefixmapper
 * @internal
 */
class MappingFileProvider
{
    /**
     * @var array<string,int[]>
     */
    protected array $map;

    /**
     * The prefixes of each language that was looked up, as keys.
     *
     * @var array<string,array<int,true>>
     */
    private array $prefixesByLanguage = [];

    /**
     * @param array<string,int[]> $map
     */
    public function __construct(array $map)
    {
        $this->map = $map;
    }

    public function getFileName(string $countryCallingCode, string $language, string $script, string $region): string
    {
        if ($language === '') {
            return '';
        }

        $languages = [$language];
        if ($language === 'zh' && ($region === 'TW' || $region === 'HK' || $region === 'MO')) {
            $languages = ['zh_Hant', $language];
        }

        $prefixLength = strlen($countryCallingCode);
        foreach ($languages as $candidateLanguage) {
            for ($i = $prefixLength; $i > 0; $i--) {
                $prefix = substr($countryCallingCode, 0, $i);
                if ($this->inMap($candidateLanguage, (int) $prefix)) {
                    return $candidateLanguage . '\\' . ucfirst($candidateLanguage) . '_' . $prefix;
                }
            }
        }

        return '';
    }

    protected function inMap(string $language, int $countryCallingCode): bool
    {
        // Do not keep anything for a language without data. The caller can pass any language, so the list
        // could grow without a limit in a long-running process.
        if (!isset($this->map[$language])) {
            return false;
        }

        $this->prefixesByLanguage[$language] ??= array_fill_keys($this->map[$language], true);

        return isset($this->prefixesByLanguage[$language][$countryCallingCode]);
    }
}

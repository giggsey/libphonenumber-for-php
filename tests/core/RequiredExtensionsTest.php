<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use FilesystemIterator;
use PhpToken;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionFunction;
use SplFileInfo;

use function array_keys;
use function count;
use function dirname;
use function file_get_contents;
use function function_exists;
use function in_array;
use function json_decode;
use function ltrim;
use function preg_match;
use function sort;
use function strlen;
use function strtolower;
use function substr;

/**
 * The library may only count on functions that every PHP has, or that come from something that
 * composer.json requires: an extension, or the polyfill of one. A function of another extension
 * works wherever that extension happens to be installed, ctype for example, and the library then
 * fails on a PHP without it. It may call such a function after asking whether it exists:
 *
 *     function_exists('ctype_digit') ? ctype_digit($number) : ...
 */
#[CoversNothing]
#[RequiresPhpExtension('tokenizer')]
class RequiredExtensionsTest extends TestCase
{
    /**
     * The extensions that PHP cannot be built without.
     */
    private const ALWAYS_THERE = ['core', 'date', 'hash', 'json', 'pcre', 'random', 'reflection', 'spl', 'standard'];

    public function testSourceOnlyCallsFunctionsItCanCountOn(): void
    {
        $root = dirname(__DIR__, 2);
        $allowed = [...self::ALWAYS_THERE, ...self::extensionsThatComposerRequires($root . '/composer.json')];

        $found = [];
        $files = 0;
        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/src', FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $files++;
            foreach (self::internalFunctionsCalledIn((string) file_get_contents($file->getPathname())) as $function => $extension) {
                if (!in_array($extension, $allowed, true)) {
                    $found[] = $function . '() of ext-' . $extension . ' in ' . substr($file->getPathname(), strlen($root) + 1);
                }
            }
        }
        sort($found);

        self::assertGreaterThan(100, $files);
        self::assertSame([], $found, 'composer.json requires neither these extensions nor a polyfill of them');
    }

    /**
     * The test has to find the calls, or it would pass whatever the library calls.
     */
    #[RequiresPhpExtension('ctype')]
    public function testFindsTheFunctionsThatCodeCalls(): void
    {
        $code = <<<'PHP'
            <?php

            namespace Example;

            use function strlen;

            class Example
            {
                // Not calls of PHP's functions: a declaration, methods and a new object.
                public function strtoupper(string $text): bool
                {
                    return $this->strtolower($text) && $this?->substr($text) && self::trim($text) && new sort($text);
                }

                public function calls(string $text): bool
                {
                    return strlen($text) > 0 && \preg_match('/a/', ltrim($text)) === 1 && token_get_all ($text) !== [] && notAFunctionOfPhp($text);
                }

                // Asked for first, so the code works without it.
                public function asksFirst(int $id): string
                {
                    return function_exists('token_name') ? token_name($id) : '';
                }

                // Asking for another function, or in another way, does not count.
                public function asksForAnother(string $text): bool
                {
                    return (function_exists('token_name') ? ctype_space($text) : false) || (\function_exists('ctype_alpha') && ctype_alpha($text));
                }
            }
            PHP;

        self::assertSame(
            [
                'strlen' => 'core',
                'preg_match' => 'pcre',
                'ltrim' => 'standard',
                'token_get_all' => 'tokenizer',
                'function_exists' => 'core',
                'ctype_space' => 'ctype',
                'ctype_alpha' => 'ctype',
            ],
            self::internalFunctionsCalledIn($code)
        );
    }

    public function testReadsTheExtensionsFromComposerJson(): void
    {
        $extensions = self::extensionsThatComposerRequires(dirname(__DIR__, 2) . '/composer.json');

        // The library uses mb_*() functions, and requires their polyfill.
        self::assertContains('mbstring', $extensions);
        self::assertNotContains('php', $extensions);
    }

    /**
     * @return list<string> lower case names of the extensions that a composer.json requires, or
     *                      requires a polyfill of
     */
    private static function extensionsThatComposerRequires(string $composerJson): array
    {
        $composer = json_decode((string) file_get_contents($composerJson), true);
        self::assertIsArray($composer);
        $requires = $composer['require'] ?? null;
        self::assertIsArray($requires);

        $extensions = [];
        foreach (array_keys($requires) as $package) {
            if (preg_match('~^(?:ext-|symfony/polyfill-)(.+)$~', (string) $package, $matches) === 1) {
                $extensions[] = strtolower($matches[1]);
            }
        }

        return $extensions;
    }

    /**
     * @return array<string,string> the functions of PHP itself that the code calls without asking
     *                              whether they exist, each with the lower case name of its extension
     */
    private static function internalFunctionsCalledIn(string $code): array
    {
        $tokens = PhpToken::tokenize($code);
        $count = count($tokens);

        $functions = [];
        foreach ($tokens as $index => $token) {
            if (!$token->is([T_STRING, T_NAME_FULLY_QUALIFIED])) {
                continue;
            }

            // A call has an opening bracket after the name. A method is called on an object or a
            // class, a new object has "new" in front, and a declaration has "function" in front.
            $next = $index + 1;
            while ($next < $count && $tokens[$next]->isIgnorable()) {
                $next++;
            }
            $previous = $index - 1;
            while ($previous >= 0 && $tokens[$previous]->isIgnorable()) {
                $previous--;
            }
            if ($next === $count
                || $tokens[$next]->text !== '('
                || ($previous >= 0 && $tokens[$previous]->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_NEW, T_FUNCTION]))
            ) {
                continue;
            }

            $name = ltrim($token->text, '\\');
            if (!function_exists($name) || self::isAskedForFirst($tokens, $previous, $name)) {
                continue;
            }
            $extension = (new ReflectionFunction($name))->getExtensionName();
            if ($extension !== false) {
                $functions[$name] = strtolower($extension);
            }
        }

        return $functions;
    }

    /**
     * Whether the tokens that end at $index are "function_exists('<name>') ?".
     *
     * @param array<int,PhpToken> $tokens
     */
    private static function isAskedForFirst(array $tokens, int $index, string $name): bool
    {
        foreach (['?', ')', null, '(', 'function_exists'] as $expected) {
            if ($index < 0) {
                return false;
            }
            $text = $tokens[$index]->text;
            if ($expected === null
                ? !$tokens[$index]->is(T_CONSTANT_ENCAPSED_STRING) || substr($text, 1, -1) !== $name
                : ltrim($text, '\\') !== $expected
            ) {
                return false;
            }
            do {
                $index--;
            } while ($index >= 0 && $tokens[$index]->isIgnorable());
        }

        return true;
    }
}

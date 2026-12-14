<?php

declare(strict_types=1);

namespace libphonenumber;

/**
 * Matcher for various regex matching
 *
 * Note that this is NOT the same as google's java PhoneNumberMatcher class.
 * This class is a minimal port of java's built-in matcher class, whereas PhoneNumberMatcher
 * is designed to recognize phone numbers embedded in any text.
 *
 * @internal
 */
class Matcher
{
    protected string $pattern;

    protected string $subject = '';

    /**
     * The subject as it is searched: the same string, unless it is not valid UTF-8.
     */
    private ?string $searchSubject = null;

    /**
     * The groups of the last successful match, as [string, byte offset] pairs.
     *
     * @var array<int,mixed>
     */
    protected array $groups = [];

    /**
     * Where the next find() starts, as a byte offset into the subject.
     */
    private int $searchIndex = 0;

    /**
     * A known position in the subject, as a byte offset and the character offset that goes with it.
     * Converting between the two starts here, so a caller that moves through the subject from
     * start to end does not walk it from the beginning for every conversion.
     */
    private int $knownByteOffset = 0;

    private int $knownCharOffset = 0;

    public function __construct(string $pattern, string $subject)
    {
        $this->pattern = str_replace('/', '\/', $pattern);
        $this->subject = $subject;
    }

    /**
     * @param int $byteOffset Where to start searching, as a byte offset into the subject
     */
    protected function doMatch(string $type = 'find', int $byteOffset = 0): bool
    {
        $final_pattern = '(?:' . $this->pattern . ')';
        switch ($type) {
            case 'matches':
                $final_pattern = '^' . $final_pattern . '$';
                break;
            case 'lookingAt':
                $final_pattern = '^' . $final_pattern;
                break;
            case 'find':
            default:
                // no changes
                break;
        }
        $final_pattern = '/' . $final_pattern . '/ui';

        // Search from the offset instead of copying the rest of the subject: the copy makes a loop
        // of find() calls over a long subject take quadratic time.
        $result = preg_match($final_pattern, $this->searchSubject(), $groups, PREG_OFFSET_CAPTURE, $byteOffset);

        if ($result === 1) {
            // The offsets are in bytes. start() and end() convert them to characters when asked.
            $this->groups = $groups;
        }

        return ($result === 1);
    }

    public function matches(): bool
    {
        return $this->doMatch('matches');
    }

    public function lookingAt(): bool
    {
        return $this->doMatch('lookingAt');
    }

    /**
     * @param int|null $offset Where to start searching, as a character offset. When null, the search
     *                         continues where the previous find() ended.
     */
    public function find(?int $offset = null): bool
    {
        return $this->findFromByteOffset($offset === null ? $this->searchIndex : $this->charToByteOffset($offset));
    }

    /**
     * The same as find(), but with the start of the search given as a byte offset, which does not
     * have to be converted. The offset must not be inside a multi-byte character.
     */
    public function findFromByteOffset(int $byteOffset): bool
    {
        if (!$this->doMatch('find', $byteOffset)) {
            return false;
        }

        // Like Java's Matcher, the next find() starts at the end of this match
        // (one character later for an empty match, so it does not loop).
        $end = $this->endByteOffset();
        $this->searchIndex = $end === $this->startByteOffset() ? $end + $this->byteLengthOfCharAt($end) : $end;
        return true;
    }

    public function groupCount(): ?int
    {
        if ($this->groups === []) {
            return null;
        }

        return count($this->groups) - 1;
    }

    public function group(?int $group = null): ?string
    {
        if ($group === null) {
            $group = 0;
        }
        return $this->groups[$group][0] ?? null;
    }

    /**
     * The end of the match or group, as a character offset.
     */
    public function end(?int $group = null): ?int
    {
        $byteOffset = $this->endByteOffset($group);

        return $byteOffset === null ? null : $this->byteToCharOffset($byteOffset);
    }

    /**
     * The start of the match or group, as a character offset.
     */
    public function start(?int $group = null): mixed
    {
        $byteOffset = $this->startByteOffset($group);

        return $byteOffset === null ? null : $this->byteToCharOffset($byteOffset);
    }

    /**
     * The end of the match or group, as a byte offset. -1 for a group that did not take part in the match.
     */
    public function endByteOffset(?int $group = null): ?int
    {
        $group ??= 0;
        if (!isset($this->groups[$group])) {
            return null;
        }
        if ($this->groups[$group][1] < 0) {
            return -1;
        }

        return $this->groups[$group][1] + strlen($this->groups[$group][0]);
    }

    /**
     * The start of the match or group, as a byte offset. -1 for a group that did not take part in the match.
     */
    public function startByteOffset(?int $group = null): ?int
    {
        $group ??= 0;
        if (!isset($this->groups[$group])) {
            return null;
        }

        return $this->groups[$group][1];
    }

    /**
     * The subject to search. A subject that is not valid UTF-8 is cleaned first, with each malformed
     * sequence replaced by "?". Taking the rest of the subject with mb_substr() did this before,
     * as a side effect, for every search. Without it, preg_match() fails on a malformed subject and
     * finds nothing, so one invalid byte would hide every number in a text.
     */
    private function searchSubject(): string
    {
        if ($this->searchSubject === null) {
            $this->searchSubject = preg_match('//u', $this->subject) === 1
                ? $this->subject
                : mb_scrub($this->subject, 'UTF-8');
        }

        return $this->searchSubject;
    }

    private function byteToCharOffset(int $byteOffset): int
    {
        if ($byteOffset < 0) {
            return -1;
        }

        // Count only the characters between the known position and the new one.
        if ($byteOffset >= $this->knownByteOffset) {
            $charOffset = $this->knownCharOffset
                + mb_strlen(substr($this->searchSubject(), $this->knownByteOffset, $byteOffset - $this->knownByteOffset));
        } else {
            $charOffset = $this->knownCharOffset
                - mb_strlen(substr($this->searchSubject(), $byteOffset, $this->knownByteOffset - $byteOffset));
        }

        $this->knownByteOffset = $byteOffset;
        $this->knownCharOffset = $charOffset;

        return $charOffset;
    }

    private function charToByteOffset(int $charOffset): int
    {
        if ($charOffset <= 0) {
            return 0;
        }
        if ($charOffset === $this->knownCharOffset) {
            return $this->knownByteOffset;
        }

        $prefix = mb_substr($this->searchSubject(), 0, $charOffset);
        $this->knownByteOffset = strlen($prefix);
        // Not $charOffset: it can be past the end of the subject.
        $this->knownCharOffset = mb_strlen($prefix);

        return $this->knownByteOffset;
    }

    /**
     * How many bytes the character at the offset uses (1 at the end of the subject).
     */
    private function byteLengthOfCharAt(int $byteOffset): int
    {
        $subject = $this->searchSubject();
        if (!isset($subject[$byteOffset])) {
            return 1;
        }

        $lead = ord($subject[$byteOffset]);
        if ($lead < 0xC0) {
            return 1;
        }
        if ($lead < 0xE0) {
            return 2;
        }

        return $lead < 0xF0 ? 3 : 4;
    }

    public function replaceFirst(string $replacement): string
    {
        return preg_replace('/' . $this->pattern . '/x', $replacement, $this->subject, 1);
    }

    public function replaceAll(string $replacement): string
    {
        return preg_replace('/' . $this->pattern . '/x', $replacement, $this->subject);
    }

    public function reset(string $input = ''): static
    {
        $this->subject = $input;
        $this->searchSubject = null;
        $this->groups = [];
        $this->searchIndex = 0;
        $this->knownByteOffset = 0;
        $this->knownCharOffset = 0;

        return $this;
    }
}

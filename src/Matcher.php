<?php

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
    /**
     * @var string
     */
    protected $pattern;

    /**
     * @var string
     */
    protected $subject = '';

    /**
     * The subject as it is searched: the same string, unless it is not valid UTF-8.
     *
     * @var string|null
     */
    private $searchSubject;

    /**
     * The groups of the last successful match, as [string, byte offset] pairs.
     *
     * @var array
     */
    protected $groups = [];

    /**
     * Where the next find() starts, as a character offset into the subject.
     *
     * @var int
     */
    private $searchIndex = 0;

    /**
     * A known position in the subject, as a byte offset and the character offset that goes with it.
     * Converting between the two starts here, so a caller that moves through the subject from
     * start to end does not walk it from the beginning for every conversion.
     *
     * @var int
     */
    private $knownByteOffset = 0;

    /**
     * @var int
     */
    private $knownCharOffset = 0;

    /**
     * @param string $pattern
     * @param string $subject
     */
    public function __construct($pattern, $subject)
    {
        $this->pattern = str_replace('/', '\/', (string) $pattern);
        $this->subject = (string) $subject;
    }

    /**
     * @param string $type
     * @param int $byteOffset Where to start searching, as a byte offset into the subject
     * @return bool
     */
    protected function doMatch($type = 'find', $byteOffset = 0)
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

    /**
     * @return bool
     */
    public function matches()
    {
        return $this->doMatch('matches');
    }

    /**
     * @return bool
     */
    public function lookingAt()
    {
        return $this->doMatch('lookingAt');
    }

    /**
     * @param int|null $offset Where to start searching, as a character offset
     * @return bool
     */
    public function find($offset = null)
    {
        if ($offset === null) {
            $offset = $this->searchIndex;
        }

        // Increment search index for the next time we call this
        $this->searchIndex++;
        return $this->findFromByteOffset($this->charToByteOffset($offset));
    }

    /**
     * The same as find(), but with the start of the search given as a byte offset, which does not
     * have to be converted. The offset must not be inside a multi-byte character.
     *
     * @param int $byteOffset
     * @return bool
     */
    public function findFromByteOffset($byteOffset)
    {
        return $this->doMatch('find', $byteOffset);
    }

    /**
     * @return int
     */
    public function groupCount()
    {
        if (empty($this->groups)) {
            return null;
        }

        return count($this->groups) - 1;
    }

    /**
     * @param int $group
     * @return string
     */
    public function group($group = null)
    {
        if ($group === null) {
            $group = 0;
        }
        return $this->groups[$group][0] ?? null;
    }

    /**
     * The end of the match or group, as a character offset.
     *
     * @param int|null $group
     * @return int|null
     */
    public function end($group = null)
    {
        $byteOffset = $this->endByteOffset($group);

        return $byteOffset === null ? null : $this->byteToCharOffset($byteOffset);
    }

    /**
     * The start of the match or group, as a character offset.
     *
     * @param int|null $group
     * @return int|null
     */
    public function start($group = null)
    {
        $byteOffset = $this->startByteOffset($group);

        return $byteOffset === null ? null : $this->byteToCharOffset($byteOffset);
    }

    /**
     * The end of the match or group, as a byte offset. -1 for a group that did not take part in the match.
     *
     * @param int|null $group
     * @return int|null
     */
    public function endByteOffset($group = null)
    {
        if ($group === null) {
            $group = 0;
        }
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
     *
     * @param int|null $group
     * @return int|null
     */
    public function startByteOffset($group = null)
    {
        if ($group === null) {
            $group = 0;
        }
        if (!isset($this->groups[$group])) {
            return null;
        }

        return $this->groups[$group][1];
    }

    /**
     * The subject to search. A subject that is not valid UTF-8 is cleaned first, with each malformed
     * sequence replaced by "?". Without it, preg_match() fails on a malformed subject and finds
     * nothing, so one invalid byte would hide every number in a text.
     *
     * @return string
     */
    private function searchSubject()
    {
        if ($this->searchSubject === null) {
            $this->searchSubject = preg_match('//u', $this->subject) === 1
                ? $this->subject
                : mb_scrub($this->subject, 'UTF-8');
        }

        return $this->searchSubject;
    }

    /**
     * @param int $byteOffset
     * @return int
     */
    private function byteToCharOffset($byteOffset)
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

    /**
     * @param int $charOffset
     * @return int
     */
    private function charToByteOffset($charOffset)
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
     * @param string $replacement
     * @return string
     */
    public function replaceFirst($replacement)
    {
        return preg_replace('/' . $this->pattern . '/x', $replacement, $this->subject, 1);
    }

    /**
     * @param string $replacement
     * @return string
     */
    public function replaceAll($replacement)
    {
        return preg_replace('/' . $this->pattern . '/x', $replacement, $this->subject);
    }

    /**
     * @param string $input
     * @return Matcher
     */
    public function reset($input = '')
    {
        $this->subject = (string) $input;
        $this->searchSubject = null;
        $this->groups = [];
        $this->searchIndex = 0;
        $this->knownByteOffset = 0;
        $this->knownCharOffset = 0;

        return $this;
    }
}

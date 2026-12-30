<?php declare(strict_types=1);

namespace FileEye\MimeMap;

/**
 * Class for parsing RFC 2045 Content-Type Header Fields.
 */
class TypeParser
{
    /**
     * Parse a mime-type and set the class variables.
     *
     * @param string $typeString
     *   MIME type string to parse.
     * @param Type $type
     *   The Type object to receive the components.
     *
     * @throws MalformedTypeException when $typeString is malformed.
     */
    public static function parse(string $typeString, Type $type): void
    {
        // Media and SubType are separated by a slash '/'.
        $media = static::parseStringPart($typeString, 0, '/');
        if (!$media['string']) {
            throw new MalformedTypeException('Media type not found');
        }
        if (!$media['delimiter_matched']) {
            throw new MalformedTypeException('Slash \'/\' to separate media type and subtype not found');
        }
        $type->setMedia(strtolower($media['string']));
        if ($media['comment'] !== null) {
            $type->setMediaComment($media['comment']);
        }

        // SubType and Parameters are separated by semicolons ';'.
        $sub = static::parseStringPart($typeString, $media['end_offset'] + 1, ';');
        if (!$sub['string']) {
            throw new MalformedTypeException('Media subtype not found');
        }
        $type->setSubType(strtolower($sub['string']));
        if ($sub['comment'] !== null) {
            $type->setSubTypeComment($sub['comment']);
        }

        // Loops through the parameter.
        while ($sub['delimiter_matched']) {
            $sub = static::parseStringPart($typeString, $sub['end_offset'] + 1, ';');
            if ($sub['string'] === '') {
                // Nothing between two semicolons, or after a trailing one.
                continue;
            }
            $tmp = explode('=', $sub['string'], 2);
            $p_name = trim($tmp[0]);
            $p_val = str_replace('\\"', '"', trim($tmp[1] ?? ''));
            $type->addParameter($p_name, $p_val, $sub['comment']);
        }
    }

    /**
     * Parses a part of the content MIME type string.
     *
     * Splits string and comment until a delimiter is found.
     *
     * @param string $string
     *   Input string.
     * @param int $offset
     *   Offset to start parsing from.
     * @param string $delimiter
     *   Stop parsing when delimiter found.
     *
     * @return array{'string': string, 'comment': string|null, 'delimiter_matched': bool, 'end_offset': int}
     *   An array with the following keys:
     *   'string' - the uncommented part of $string
     *   'comment' - the comment part of $string
     *   'delimiter_matched' - true if a $delimiter stopped the parsing, false
     *                         otherwise
     *   'end_offset' - the last position parsed in $string.
     */
    public static function parseStringPart(string $string, int $offset, string $delimiter): array
    {
        $inquote   = false;
        $incomment = 0;
        $newstring = '';
        $comment = '';
        $length = strlen($string);
        $offset = max(0, min($offset, $length));
        $delimiterPattern = strlen($delimiter) === 1 ? preg_quote($delimiter, '~') : null;
        $delimiterClass = $delimiterPattern === null ? '' : $delimiterPattern;
        // Tokenize escapes and syntax markers before interpreting parser state.
        $pattern = '~\\\\[\\s\\S]|[()"]'
          . ($delimiterClass === '' ? '' : '|' . $delimiterClass)
          . '|[^\\\\()"'
          . $delimiterClass
          . ']+|.~s';
        $matches = [];
        if (preg_match_all($pattern, substr($string, $offset), $matches, PREG_OFFSET_CAPTURE) === false) {
            throw new MalformedTypeException('Unable to tokenize MIME type');
        }
        $endOffset = $length;
        $delimiterMatched = false;

        foreach ($matches[0] as [$token, $tokenOffset]) {
            $tokenOffset += $offset;
            if ($delimiterPattern !== null && $token === $delimiter && !$inquote && $incomment === 0) {
                $endOffset = $tokenOffset;
                $delimiterMatched = true;
                break;
            }

            if ($token[0] === '\\') {
                if ($incomment > 0) {
                    $comment .= $token;
                } else {
                    $newstring .= substr($token, 1);
                }
                continue;
            }

            if (!$inquote && $token === '(') {
                $incomment++;
                continue;
            }

            if (!$inquote && $incomment > 0 && $token === ')') {
                $incomment--;
                if ($incomment === 0) {
                    $comment .= ' ';
                }
                continue;
            }

            if ($token === '"') {
                if ($incomment > 0) {
                    $comment .= $token;
                } else {
                    $inquote = !$inquote;
                }
                continue;
            }

            if ($incomment === 0) {
                $newstring .= $token;
            } else {
                $comment .= $token;
            }
        }

        if ($incomment > 0) {
            throw new MalformedTypeException('Comment closing bracket missing: ' . $comment);
        }

        return [
          'string' => trim($newstring),
          'comment' => empty($comment) ? null : trim($comment),
          'delimiter_matched' => $delimiterMatched,
          'end_offset' => $endOffset,
        ];
    }
}

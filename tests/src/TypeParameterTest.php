<?php declare(strict_types=1);

namespace FileEye\MimeMap\Test;

use FileEye\MimeMap\Type;
use FileEye\MimeMap\TypeParameter;
use FileEye\MimeMap\UndefinedException;
use PHPUnit\Framework\Attributes\DataProvider;

class TypeParameterTest extends MimeMapTestBase
{
    public function testHasComment(): void
    {
        $mt = new Type('image/png; a="parameter" (with a comment)');
        $this->assertSame('a', $mt->getParameter('a')->getName());
        $this->assertSame('parameter', $mt->getParameter('a')->getValue());
        $this->assertTrue($mt->getParameter('a')->hasComment());
        $this->assertSame('with a comment', $mt->getParameter('a')->getComment());
        $mt = new Type('image/png;param=foo(with a comment)');
        $this->assertSame('param', $mt->getParameter('param')->getName());
        $this->assertSame('foo', $mt->getParameter('param')->getValue());
        $this->assertTrue($mt->getParameter('param')->hasComment());
        $this->assertSame('with a comment', $mt->getParameter('param')->getComment());
    }

    public function testHasCommentNegative(): void
    {
        $mt = new Type('image/png; a="parameter"');
        $this->assertSame('a', $mt->getParameter('a')->getName());
        $this->assertSame('parameter', $mt->getParameter('a')->getValue());
        $this->assertFalse($mt->getParameter('a')->hasComment());
        $mt = new Type('image/png;foo=bar');
        $this->assertSame('foo', $mt->getParameter('foo')->getName());
        $this->assertSame('bar', $mt->getParameter('foo')->getValue());
        $this->assertFalse($mt->getParameter('foo')->hasComment());
        $this->expectException(UndefinedException::class);
        $this->expectExceptionMessage('Parameter comment is not defined');
        $comment = $mt->getParameter('foo')->getComment();
    }

    /**
     * @return array<string,array{0: string, 1: string}>
     */
    public static function quotedValueProvider(): array
    {
        return [
            'quote' => ['a"b', 'text/plain; p="a\"b"'],
            'backslash' => ['a\b', 'text/plain; p="a\\\\b"'],
            'trailing backslash' => ['C:\temp\\', 'text/plain; p="C:\\\\temp\\\\"'],
            'backslash and quote' => ['a\"b', 'text/plain; p="a\\\\\"b"'],
        ];
    }

    #[DataProvider('quotedValueProvider')]
    public function testQuotedValue(string $value, string $expected): void
    {
        $mt = new Type('text/plain');
        $mt->addParameter('p', $value);
        $this->assertSame($expected, $mt->toString());
        $this->assertSame($value, (new Type($expected))->getParameter('p')->getValue());
    }
}

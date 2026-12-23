<?php declare(strict_types=1);

namespace FileEye\MimeMap\Test;

use FileEye\MimeMap\Extension;
use FileEye\MimeMap\Map\MinimalMap;
use FileEye\MimeMap\Type;
use PHPUnit\Framework\Attributes\BackupStaticProperties;

#[BackupStaticProperties(true)]
class MinimalMapTest extends MimeMapTestBase
{
    public function testMinimalMapContainsTop100List(): void
    {
        $this->assertCount(100, MinimalMap::MIME_TYPES);
        $this->assertSame('txt', (new Type('text/plain', MinimalMap::class))->getDefaultExtension());
    }

    public function testMinimalMapFallsBackToFullMap(): void
    {
        $this->assertSame('sub', (new Type('text/vnd.dvb.subtitle', MinimalMap::class))->getDefaultExtension());
        $this->assertSame('application/x-lyx', (new Extension('lyx', MinimalMap::class))->getDefaultType());
    }
}

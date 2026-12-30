<?php declare(strict_types=1);

namespace FileEye\MimeMap\Test;

use FileEye\MimeMap\Extension;
use FileEye\MimeMap\Map\EmptyMap;
use FileEye\MimeMap\Map\MinimalMap;
use FileEye\MimeMap\MapUpdater;
use FileEye\MimeMap\Type;
use PHPUnit\Framework\Attributes\BackupStaticProperties;
use Symfony\Component\Yaml\Yaml;

#[BackupStaticProperties(true)]
class MinimalMapTest extends MimeMapTestBase
{
    public function testBuildScriptCreatesTheMinimalMap(): void
    {
        /** @var array{0: array{0: string, 1: string, 2: non-empty-list<string>}} $commands */
        $commands = Yaml::parseFile(MapUpdater::getMinimalMapBuildFile());
        /** @var list<string> $types */
        $types = Yaml::parseFile(MapUpdater::getMinimalMapTypesFile());
        $this->assertCount(100, $types);
        $this->assertNotContains('<other>', $types);
        $this->assertSame('loadMapFromDefaultMapFile', $commands[0][1]);
        $this->assertSame('resources/minimal_map_types.yml', $commands[0][2][0]);

        $updater = new MapUpdater();
        $updater->selectBaseMap(EmptyMap::class);
        $this->assertSame([], $updater->loadMapFromDefaultMapFile(MapUpdater::getMinimalMapTypesFile()));
        $this->assertSame(MinimalMap::getInstance()->getMapArray(), $updater->getMap()->getMapArray());
        $this->assertSame('txt', (new Type('text/plain', MinimalMap::class))->getDefaultExtension());
    }

    public function testMinimalMapFallsBackToFullMap(): void
    {
        $this->assertSame('sub', (new Type('text/vnd.dvb.subtitle', MinimalMap::class))->getDefaultExtension());
        $this->assertSame('application/x-lyx', (new Extension('lyx', MinimalMap::class))->getDefaultType());
    }
}

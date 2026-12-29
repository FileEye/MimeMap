<?php declare(strict_types=1);

namespace FileEye\MimeMap\Test;

use FileEye\MimeMap\Command\CommonCrawlCommand;

class CommonCrawlCommandTest extends MimeMapTestBase
{
    public function testSelectsTheLatest100MimesAndExcludesOtherBucket(): void
    {
        $csv = "CC-MAIN-2025-51,text/old,1000,1000,1.0\n"
            . "CC-MAIN-2026-03,<other>,10000,10000,10.0\n";
        for ($i = 0; $i < 101; $i++) {
            $csv .= sprintf("CC-MAIN-2026-03,application/x-test-%03d,%d,%d,0.1\n", $i, 101 - $i, 101 - $i);
        }

        $command = new class extends CommonCrawlCommand {
            /**
             * @return array{string, list<string>, float}
             */
            public function parse(string $contents): array
            {
                return $this->parseStatistics($contents);
            }
        };
        [$crawl, $types] = $command->parse($csv);

        $this->assertSame('CC-MAIN-2026-03', $crawl);
        $this->assertCount(100, $types);
        $this->assertSame('application/x-test-000', $types[0]);
        $this->assertSame('application/x-test-099', $types[99]);
        $this->assertNotContains('<other>', $types);
        $this->assertNotContains('text/old', $types);
    }
}

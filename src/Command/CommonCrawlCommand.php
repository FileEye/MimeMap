<?php declare(strict_types=1);

namespace FileEye\MimeMap\Command;

use FileEye\MimeMap\MapUpdater;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Yaml\Yaml;

/**
 * Refreshes the minimal-map MIME type list from Common Crawl statistics.
 */
class CommonCrawlCommand extends Command
{
    const STATISTICS_URL = 'https://raw.githubusercontent.com/commoncrawl/cc-crawl-statistics/master/plots/mimetypes.csv';

    protected function configure(): void
    {
        $this
            ->setName('commoncrawl:update-mime-types')
            ->setDescription('Refreshes the minimal MIME type list from Common Crawl statistics.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $contents = @file_get_contents(self::STATISTICS_URL);
        if ($contents === false) {
            $io->error('Failed loading Common Crawl MIME type statistics.');
            return Command::FAILURE;
        }

        try {
            [$crawl, $types, $share] = $this->parseStatistics($contents);
        } catch (\RuntimeException $e) {
            $io->error($e->getMessage());
            return Command::FAILURE;
        }

        $resource = MapUpdater::getMinimalMapTypesFile();
        $resourceContents = "# Common Crawl top MIME types; refreshed from {$crawl}.\n"
            . Yaml::dump($types, 2, 2);
        if (file_put_contents($resource, $resourceContents) === false) {
            $io->error('Failed writing MIME type list to ' . $resource);
            return Command::FAILURE;
        }

        $io->success(sprintf(
            'Updated %s with %d MIME types from %s (%.4f%% cumulative share).',
            $resource,
            count($types),
            $crawl,
            $share,
        ));
        $io->writeln('Rebuild MinimalMap with: fileeye-mimemap update --class FileEye\\MimeMap\\Map\\MinimalMap --script resources/minimal_map_build.yml');

        return Command::SUCCESS;
    }

    /**
     * Selects the top 100 MIME types from the latest crawl in the CSV.
     *
     * @return array{string, list<string>, float}
     */
    protected function parseStatistics(string $contents): array
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new \RuntimeException('Failed reading Common Crawl MIME type statistics.');
        }
        if (fwrite($stream, $contents) === false) {
            fclose($stream);
            throw new \RuntimeException('Failed reading Common Crawl MIME type statistics.');
        }
        rewind($stream);

        /**
         * @var array<int,array{
         *   name: string,
         *   types: array<string,array{count: int, share: float}>
         * }> $crawls
         */
        $crawls = [];
        while (($row = fgetcsv($stream, null, ',', '"', '')) !== false) {
            if (count($row) < 5) {
                continue;
            }
            $crawl = $row[0] ?? null;
            $type = $row[1] ?? null;
            $count = $row[2] ?? null;
            $share = $row[4] ?? null;
            if (!is_string($crawl)
                || !is_string($type)
                || $type === '<other>'
                || !preg_match('/^CC-MAIN-(\d{4})-(\d{2})$/', $crawl, $matches)
                || !is_numeric($count)
                || !is_numeric($share)) {
                continue;
            }
            $crawlKey = ((int) $matches[1] * 100) + (int) $matches[2];
            $crawls[$crawlKey]['name'] = $crawl;
            $crawls[$crawlKey]['types'][$type] = [
                'count' => (int) $count,
                'share' => (float) $share,
            ];
        }
        fclose($stream);

        if ($crawls === []) {
            throw new \RuntimeException('No MIME type distribution data found in Common Crawl statistics.');
        }

        $latestKey = max(array_keys($crawls));
        $latest = $crawls[$latestKey];
        if ($latest['types'] === []) {
            throw new \RuntimeException('No MIME types found in the latest Common Crawl distribution.');
        }
        /** @var list<array{type: string, count: int, share: float}> $types */
        $types = [];
        foreach ($latest['types'] as $type => $data) {
            $types[] = ['type' => $type, ...$data];
        }
        usort($types, static function (array $a, array $b): int {
            /** @var array{type: string, count: int, share: float} $a */
            /** @var array{type: string, count: int, share: float} $b */
            return ($b['count'] <=> $a['count']) ?: strcmp($a['type'], $b['type']);
        });
        $types = array_slice($types, 0, 100);

        /** @var list<string> $typeNames */
        $typeNames = array_column($types, 'type');
        return [
            $latest['name'],
            $typeNames,
            (float) array_sum(array_column($types, 'share')),
        ];
    }
}

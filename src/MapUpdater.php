<?php declare(strict_types=1);

namespace FileEye\MimeMap;

use FileEye\MimeMap\Map\DefaultMap;
use FileEye\MimeMap\Map\EmptyMap;
use FileEye\MimeMap\Map\MimeMapInterface;
use Symfony\Component\Yaml\Yaml;

/**
 * Compiles the MIME type to file extension map.
 */
class MapUpdater
{
    /**
     * The default, empty, base map to use for update.
     */
    const DEFAULT_BASE_MAP_CLASS = EmptyMap::class;

    /**
     * The map object to update.
     */
    protected MimeMapInterface $map;

    /**
     * Returns the default file with override commands to be executed.
     *
     * The YAML file provides an array of calls to MapHandler methods to be
     * executed sequentially. Each entry indicates the method to be invoked and
     * the arguments to be passed in.
     */
    public static function getDefaultMapBuildFile(): string
    {
        return __DIR__ . '/../resources/default_map_build.yml';
    }

    /**
     * Returns the build script for the minimal MIME type map.
     */
    public static function getMinimalMapBuildFile(): string
    {
        return __DIR__ . '/../resources/minimal_map_build.yml';
    }

    /**
     * Returns the file containing the Common Crawl MIME type list.
     */
    public static function getMinimalMapTypesFile(): string
    {
        return __DIR__ . '/../resources/minimal_map_types.yml';
    }

    /**
     * Returns the map object being updated.
     *
     * @return MimeMapInterface
     */
    public function getMap(): MimeMapInterface
    {
        return $this->map;
    }

    /**
     * Sets the map object to update.
     *
     * @param class-string<MimeMapInterface> $mapClass
     *   The FQCN of the map to be updated.
     */
    public function selectBaseMap(string $mapClass): MapUpdater
    {
        $this->map = MapHandler::map($mapClass);
        $this->map->backup();
        return $this;
    }

    /**
     * Loads a new type-to-extension map reading from a file in Apache format.
     *
     * @param string $source_file
     *   The source file. The file must conform to the format in the Apache
     *   source code repository file where MIME types and file extensions are
     *   associated.
     *
     * @return list<string>
     *   A list of error messages.
     *
     * @throws SourceUpdateException
     *   If it was not possible to access the source file.
     */
    public function loadMapFromApacheFile(string $source_file): array
    {
        $errors = [];

        $lines = @file($source_file);
        if ($lines == false) {
            throw new SourceUpdateException("Failed accessing {$source_file}");
        }
        $i = 1;
        foreach ($lines as $line) {
            if ($line[0] == '#') {
                $i++;
                continue;
            }
            $line = preg_replace("#\\s+#", ' ', trim($line));
            if (is_string($line)) {
                $parts = explode(' ', $line);
                $type = array_shift($parts);
                foreach ($parts as $extension) {
                    $this->map->addTypeExtensionMapping($type, $extension);
                }
            } else {
                $errors[] = "Error processing line $i";
            }
            $i++;
        }
        $this->map->sort();

        return $errors;
    }

    /**
     * Copies selected MIME types from the full map into the map being built.
     *
     * Types absent from the full map are ignored, as Common Crawl's top list
     * can include MIME types not present in the source map.
     *
     * @param list<string> $types
     *   The MIME types to copy.
     *
     * @return list<string>
     *   A list of error messages.
     */
    public function loadMapFromDefaultMap(array $types): array
    {
        $selectedTypes = array_fill_keys($types, true);

        $source = DefaultMap::getInstance()->getMapArray();
        $aliases = [];

        foreach ($source['t'] as $type => $entry) {
            if (!isset($selectedTypes[$type])) {
                continue;
            }

            foreach ($entry['desc'] ?? [] as $description) {
                $this->map->addTypeDescription((string) $type, (string) $description);
            }
            foreach ($entry['e'] ?? [] as $extension) {
                $this->map->addTypeExtensionMapping((string) $type, (string) $extension);
            }
            foreach ($entry['a'] ?? [] as $alias) {
                $aliases[$alias] = true;
            }
        }

        foreach ($source['t'] as $type => $entry) {
            if (!isset($selectedTypes[$type])) {
                continue;
            }
            foreach ($entry['a'] ?? [] as $alias) {
                $this->map->addTypeAlias((string) $type, (string) $alias);
            }
        }

        foreach ($aliases as $alias => $_) {
            foreach ($source['a'][$alias]['e'] ?? [] as $extension) {
                $this->map->addTypeExtensionMapping((string) $alias, (string) $extension);
            }
        }

        foreach ($source['e'] as $extension => $entry) {
            foreach ($entry['t'] ?? [] as $type) {
                if ((isset($selectedTypes[$type]) || isset($aliases[$type]))
                    && !$this->map->hasAlias((string) $type)) {
                    $this->map->setExtensionDefaultType((string) $extension, (string) $type);
                    break;
                }
            }
        }

        $this->map->sort();
        return [];
    }

    /**
     * Loads the MIME type list from YAML and copies those types from DefaultMap.
     *
     * @param string $typesFile
     *   The YAML file containing a list of MIME types.
     *
     * @return list<string>
     *   A list of error messages.
     */
    public function loadMapFromDefaultMapFile(string $typesFile): array
    {
        if (!is_file($typesFile)) {
            $typesFile = dirname(__DIR__) . '/' . ltrim($typesFile, '/');
        }
        $types = Yaml::parseFile($typesFile);
        if (!is_array($types) || !array_is_list($types)) {
            throw new SourceUpdateException('Invalid MIME type list in ' . $typesFile);
        }
        foreach ($types as $type) {
            if (!is_string($type)) {
                throw new SourceUpdateException('Invalid MIME type list in ' . $typesFile);
            }
        }

        /** @var list<string> $types */
        return $this->loadMapFromDefaultMap($types);
    }

    /**
     * Loads a new type-to-extension map reading from a Freedesktop.org file.
     *
     * @param string $source_file
     *   The source file. The file must conform to the format in the
     *   Freedesktop.org database.
     *
     * @return list<string>
     *   A list of error messages.
     *
     * @throws SourceUpdateException
     *   If it was not possible to access the source file.
     */
    public function loadMapFromFreedesktopFile(string $source_file): array
    {
        $errors = [];

        $contents = @file_get_contents($source_file);
        if ($contents == false) {
            throw new SourceUpdateException('Failed loading file ' . $source_file);
        }

        $xml = @simplexml_load_string($contents);
        if ($xml == false) {
            $errors[] = 'Malformed XML in file ' . $source_file;
            return $errors;
        }

        $aliases = [];

        foreach ($xml as $node) {
            $type = (string) $node['type'];

            $exts = [];
            foreach ($node->glob as $glob) {
                $pattern = (string) $glob['pattern'];
                if (strpbrk($pattern, '?[](){}|^$\\')) {
                    $errors[] = $type . ': invalid pattern "' . $pattern . '", looks like a regular expression';
                    continue;
                }
                if ('*' != $pattern[0] || '.' != $pattern[1]) {
                    continue;
                }
                $exts[] = substr($pattern, 2);
            }
            if (empty($exts)) {
                continue;
            }

            // Add description.
            if (isset($node->comment)) {
                $this->map->addTypeDescription($type, (string) $node->comment[0]);
            }
            if (isset($node->acronym)) {
                $acronym = (string) $node->acronym;
                /** @var ?string $expandedAcronym */
                $expandedAcronym = $node->{'expanded-acronym'} ?? null;
                if (isset($expandedAcronym)) {
                    $acronym .= ': ' . $expandedAcronym;
                }
                $this->map->addTypeDescription($type, $acronym);
            }

            // Add extensions.
            foreach ($exts as $ext) {
                $this->map->addTypeExtensionMapping($type, $ext);
            }

            // All aliases are accumulated and processed at the end of the
            // cycle to allow proper consistency checking on the completely
            // developed list of types.
            foreach ($node->alias as $alias) {
                $aliases[$type][] = (string) $alias['type'];
            }
        }

        // Add all the aliases, provide logging of errors.
        foreach ($aliases as $type => $a) {
            foreach ($a as $alias) {
                try {
                    $this->map->addTypeAlias($type, $alias);
                } catch (MappingException $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }
        $this->map->sort();

        return $errors;
    }

    /**
     * Applies to the map an array of overrides.
     *
     * @param array<int,array{0: string, 1: array<string>}> $overrides
     *   The overrides to be applied.
     *
     * @return list<string>
     *   A list of error messages.
     */
    public function applyOverrides(array $overrides): array
    {
        $errors = [];

        foreach ($overrides as $command) {
            try {
                $callable = [$this->map, $command[0]];
                assert(is_callable($callable));
                call_user_func_array($callable, $command[1]);
            } catch (MappingException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $this->map->sort();

        return $errors;
    }

    /**
     * Updates the map at a destination PHP file.
     */
    public function writeMapToPhpClassFile(string $destinationFile): MapUpdater
    {
        $content = @file_get_contents($destinationFile);
        if ($content == false) {
            throw new \RuntimeException('Failed loading file ' . $destinationFile);
        }

        $map = "protected static \$map = " . preg_replace('/\s+$/m', '', var_export($this->map->getMapArray(), true)) . ";";
        // Skip over quoted strings, they may contain a semicolon. Use a callback
        // as the map may contain sequences like '$1', that are special in a
        // replacement string.
        $newContent = preg_replace_callback(
            <<<'REGEX'
            #protected static \$map = (?:[^';]|'(?:[^'\\]|\\.)*+')*+;#s
            REGEX,
            fn (): string => $map,
            $content
        );
        file_put_contents($destinationFile, $newContent);

        return $this;
    }
}

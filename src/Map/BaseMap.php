<?php declare(strict_types=1);

namespace FileEye\MimeMap\Map;

use FileEye\MimeMap\MappingException;

/**
 * Abstract base class for managing MimeMap maps.
 *
 * This class cannot be instantiated.
 *
 * @phpstan-import-type GenericMap from MapInterface
 * @phpstan-import-type MapEntry from MapInterface
 * @phpstan-import-type MapSubEntry from MapInterface
 */
abstract class BaseMap implements MapInterface
{
    /**
     * Singleton instance.
     *
     * @var MapInterface|null
     */
    protected static $instance;

    /**
     * Mapping between file extensions and MIME types.
     *
     * @var GenericMap
     */
    protected static $map = [];

    /**
     * A backup of the mapping between file extensions and MIME types.
     *
     * Used during the map update process.
     *
     * @var GenericMap|null
     */
    protected static ?array $backupMap;

    public function __construct()
    {
    }

    public function backup(): void
    {
        static::$backupMap = static::$map;
    }

    public function reset(): void
    {
        if (isset(static::$backupMap)) {
            static::$map = static::$backupMap;
        }
        static::$backupMap = null;
    }

    public static function getInstance(): MapInterface
    {
        $instanceProperty = (new \ReflectionClass(static::class))->getProperty('instance');
        if ($instanceProperty->getDeclaringClass()->getName() !== static::class) {
            throw new \LogicException(
                sprintf('Map class %s must declare protected static $instance.', static::class)
            );
        }
        if (!isset(static::$instance)) {
            static::$instance = new static();
        }
        return static::$instance;
    }

    public function getFileName(): string
    {
        throw new \LogicException(__METHOD__ . ' is not implemented in ' . get_called_class());
    }

    public function getMapArray(): array
    {
        return static::$map;
    }

    public function sort(): MapInterface
    {
        foreach (array_keys(static::$map) as $k) {
            ksort(static::$map[$k]);
            foreach (static::$map[$k] as &$sub) {
                ksort($sub);
            }
        }
        return $this;
    }

    /**
     * Gets a list of entries of the map.
     *
     * @param string $entry
     *   The main array entry.
     * @param string|null $match
     *   (Optional) a match wildcard to limit the list.
     *
     * @return list<int|string>
     *   The list of the entries.
     */
    protected function listEntries(string $entry, ?string $match = null): array
    {
        if (!isset(static::$map[$entry])) {
            return [];
        }

        $list = array_keys(static::$map[$entry]);

        if (is_null($match)) {
            return $list;
        } else {
            $re = str_replace('\*', '.*', preg_quote($match, '/'));
            return array_values(array_filter($list, function (int|string $v) use ($re): bool {
                return preg_match("/^{$re}$/Ds", (string) $v) === 1;
            }));
        }
    }

    /**
     * Gets the content of an entry of the map.
     *
     * @param int|string $entry
     *   The main array entry.
     * @param int|string $entryKey
     *   The main entry value.
     *
     * @return MapEntry
     *   The values of the entry, or empty array if missing.
     */
    protected function getMapEntry(int|string $entry, int|string $entryKey): array
    {
        return static::$map[$entry][$entryKey] ?? [];
    }

    /**
     * Gets the content of a subentry of the map.
     *
     * @param int|string $entry
     *   The main array entry.
     * @param int|string $entryKey
     *   The main entry value.
     * @param int|string $subEntry
     *   The sub entry.
     *
     * @return MapSubEntry
     *   The values of the subentry, or empty array if missing.
     */
    protected function getMapSubEntry(int|string $entry, int|string $entryKey, int|string $subEntry): array
    {
        return static::$map[$entry][$entryKey][$subEntry] ?? [];
    }

    /**
     * Searches a value in a subentry of the map.
     *
     * Values are compared as strings. A loose comparison would consider
     * different numeric strings, for example '1' and '001', to be equal.
     *
     * @param scalar $value
     *   The value to search.
     * @param MapSubEntry $values
     *   The values of the subentry.
     *
     * @return int|false
     *   The key of the value, or false if the value is not present.
     */
    protected function searchValue(bool|float|int|string $value, array $values): int|false
    {
        return array_search((string) $value, array_map('strval', $values), true);
    }

    /**
     * Adds an entry to the map.
     *
     * Checks that no duplicate entries are made.
     *
     * @param int|string $entry
     *   The main array entry.
     * @param int|string $entryKey
     *   The main entry value.
     * @param int|string $subEntry
     *   The sub entry.
     * @param scalar $value
     *   The value to add.
     *
     * @return MapInterface
     */
    protected function addMapSubEntry(int|string $entry, int|string $entryKey, int|string $subEntry, bool|float|int|string $value): MapInterface
    {
        if (!isset(static::$map[$entry][$entryKey][$subEntry])) {
            static::$map[$entry][$entryKey][$subEntry] = [$value];
        } else {
            if ($this->searchValue($value, static::$map[$entry][$entryKey][$subEntry]) === false) {
                static::$map[$entry][$entryKey][$subEntry][] = $value;
            }
        }
        return $this;
    }

    /**
     * Removes an entry from the map.
     *
     * @param int|string $entry
     *   The main array entry.
     * @param int|string $entryKey
     *   The main entry value.
     * @param int|string $subEntry
     *   The sub entry.
     * @param scalar $value
     *   The value to remove.
     *
     * @return bool
     *   true if the entry was removed, false if the entry was not present.
     */
    protected function removeMapSubEntry(int|string $entry, int|string $entryKey, int|string $subEntry, bool|float|int|string $value): bool
    {
        // Return false if no entry.
        if (!isset(static::$map[$entry][$entryKey][$subEntry])) {
            return false;
        }

        // Return false if no value.
        $k = $this->searchValue($value, static::$map[$entry][$entryKey][$subEntry]);
        if ($k === false) {
            return false;
        }

        // Remove the map sub entry key.
        unset(static::$map[$entry][$entryKey][$subEntry][$k]);

        // Remove the sub entry if no more values.
        if (empty(static::$map[$entry][$entryKey][$subEntry])) {
            unset(static::$map[$entry][$entryKey][$subEntry]);
        } else {
            // Resequence the remaining values.
            $tmp = [];
            foreach (static::$map[$entry][$entryKey][$subEntry] as $v) {
                $tmp[] = $v;
            }
            static::$map[$entry][$entryKey][$subEntry] = $tmp;
        }

        // Remove the entry if no more values.
        if (empty(static::$map[$entry][$entryKey])) {
            unset(static::$map[$entry][$entryKey]);
        }

        return true;
    }

    /**
     * Sets a value as the default for an entry.
     *
     * @param int|string $entry
     *   The main array entry.
     * @param int|string $entryKey
     *   The main entry value.
     * @param int|string $subEntry
     *   The sub entry.
     * @param scalar $value
     *   The value to add.
     *
     * @throws MappingException if no mapping found.
     *
     * @return MapInterface
     */
    protected function setValueAsDefault(int|string $entry, int|string $entryKey, int|string $subEntry, bool|float|int|string $value): MapInterface
    {
        // Throw exception if no entry.
        if (!isset(static::$map[$entry][$entryKey][$subEntry])) {
            throw new MappingException("Cannot set '{$value}' as default for '{$entryKey}', '{$entryKey}' not defined");
        }

        // Throw exception if no entry-value pair.
        $k = $this->searchValue($value, static::$map[$entry][$entryKey][$subEntry]);
        if ($k === false) {
            throw new MappingException("Cannot set '{$value}' as default for '{$entryKey}', '{$value}' not associated to '{$entryKey}'");
        }

        // Move value to top of array and resequence the rest.
        $tmp = [$value];
        foreach (static::$map[$entry][$entryKey][$subEntry] as $kk => $v) {
            if ($kk === $k) {
                continue;
            }
            $tmp[] = $v;
        }
        static::$map[$entry][$entryKey][$subEntry] = $tmp;

        return $this;
    }
}

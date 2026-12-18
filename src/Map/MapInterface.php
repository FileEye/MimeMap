<?php declare(strict_types=1);

namespace FileEye\MimeMap\Map;

/**
 * Interface for maps.
 *
 * @phpstan-type GenericMap array<int|string,array<int|string,MapEntry>>
 * @phpstan-type MapEntry array<int|string,MapSubEntry>
 * @phpstan-type MapSubEntry array<int<0,max>,scalar>
 */
interface MapInterface
{
    /**
     * Constructor.
     */
    public function __construct();

    /**
     * Returns the singleton.
     *
     * @return MapInterface
     */
    public static function getInstance(): MapInterface;

    /**
     * Returns the map's class fully qualified filename.
     */
    public function getFileName(): string;

    /**
     * Gets the map array.
     *
     * @return GenericMap
     */
    public function getMapArray(): array;

    /**
     * Sorts the map.
     *
     * @return MapInterface
     */
    public function sort(): MapInterface;

    /**
     * Backs up the map array.
     */
    public function backup(): void;

    /**
     * Resets the map array to the backup.
     */
    public function reset(): void;
}

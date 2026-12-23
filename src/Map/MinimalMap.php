<?php declare(strict_types=1);

namespace FileEye\MimeMap\Map;

/**
 * Minimal MIME type map built from the most common Common Crawl MIME types.
 *
 * Exact lookups for types outside this map deliberately fail. Consumers may
 * then fall back to DefaultMap for complete coverage.
 */
class MinimalMap extends AbstractMap
{
    protected static $instance;
    protected static $map = [];
    protected static ?array $backupMap;

    /**
     * MIME types selected from Common Crawl's top-100 distributions.
     *
     * @var list<string>
     */
    public const MIME_TYPES = [
        '<other>',
        'application/atom+xml',
        'application/calendar',
        'application/download',
        'application/epub+zip',
        'application/force-download',
        'application/gpx+xml',
        'application/ics',
        'application/javascript',
        'application/json',
        'application/ld+json',
        'application/marc',
        'application/msword',
        'application/octet-stream',
        'application/pdf',
        'application/pgp-encrypted',
        'application/pgp-signature',
        'application/postscript',
        'application/rdf+xml',
        'application/rss+xml',
        'application/rtf',
        'application/save-to-disk',
        'application/text',
        'application/unknown',
        'application/vnd.android.package-archive',
        'application/vnd.google-earth.kml+xml',
        'application/vnd.google-earth.kmz',
        'application/vnd.ms-excel',
        'application/vnd.ms-powerpoint',
        'application/vnd.ms-word',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/xhtml+xml',
        'application/xml',
        'application/zip',
        'application/x-bibtex',
        'application/x-bittorrent',
        'application/x-debian-package',
        'application/x-download',
        'application/x-endnote-refer',
        'application/x-gzip',
        'application/x-httpd-php',
        'application/x-java-jnlp-file',
        'application/x-javascript',
        'application/x-json',
        'application/x-mobipocket-ebook',
        'application/x-msdownload',
        'application/x-netcdf',
        'application/x-research-info-systems',
        'application/x-shockwave-flash',
        'application/x-tar',
        'application/x-tex',
        'application/x-troff-man',
        'application/x-zip-compressed',
        'audio/mpeg',
        'audio/x-mpegurl',
        'audio/x-scpls',
        'audio/x-wav',
        'binary/octet-stream',
        'image/gif',
        'image/jpeg',
        'image/jpg',
        'image/jp2',
        'image/png',
        'image/pjpeg',
        'image/svg+xml',
        'image/tiff',
        'image/vnd.djvu',
        'image/webp',
        'message/rfc822',
        'text/calendar',
        'text/css',
        'text/csv',
        'text/directory',
        'text/enriched',
        'text/html',
        'text/javascript',
        'text/markdown',
        'text/plain',
        'text/prs.lines.tag',
        'text/tab-separated-values',
        'text/turtle',
        'text/vcard',
        'text/x-bibtex',
        'text/x-c',
        'text/x-csrc',
        'text/x-diff',
        'text/x-patch',
        'text/x-perl',
        'text/x-python',
        'text/x-java',
        'text/x-sql',
        'text/x-vcard',
        'text/xml',
        'unknown/unknown',
        'video/mp4',
        'video/webm',
        'video/x-ms-asf',
    ];

    public function __construct()
    {
        parent::__construct();
        if (static::$map !== []) {
            return;
        }

        $full = DefaultMap::getInstance()->getMapArray();
        $selected = array_fill_keys(self::MIME_TYPES, true);
        $aliases = [];

        foreach (self::MIME_TYPES as $type) {
            if (isset($full['t'][$type])) {
                static::$map['t'][$type] = $full['t'][$type];
                foreach ($full['t'][$type]['a'] ?? [] as $alias) {
                    $aliases[$alias] = $type;
                }
            }
        }

        foreach ($aliases as $alias => $type) {
            if (isset($full['a'][$alias])) {
                static::$map['a'][$alias] = $full['a'][$alias];
            }
            if (isset($full['t'][$type]['a']) && !in_array($alias, $full['t'][$type]['a'], true)) {
                continue;
            }
        }

        foreach ($full['e'] ?? [] as $extension => $entry) {
            $types = array_values(array_filter(
                $entry['t'] ?? [],
                static fn (int|string $type): bool =>
                    isset($selected[$type]) || isset($aliases[$type])
            ));
            if ($types !== []) {
                static::$map['e'][$extension] = ['t' => $types];
            }
        }
    }

    public function getFileName(): string
    {
        return __FILE__;
    }
}

<?php declare(strict_types=1);

namespace FileEye\MimeMap\Map;

/**
 * Class for mapping file extensions to MIME types.
 *
 * This is MimeMap's default map.
 *
 * @phpstan-import-type MimeMap from MimeMapInterface
 */
class DefaultMap extends AbstractMap
{
    protected static $instance;
    protected static ?array $backupMap;

    public function getFileName(): string
    {
        return __FILE__;
    }

    /**
     * Mapping between file extensions and MIME types.
     *
     * The array has three main keys, 't' that stores MIME types, 'e' that map
     * file extensions to MIME types, and 'a' that store MIME type aliases.
     *
     * The entire map is created automatically by running
     *  $ fileye-mimemap update [URL] [YAML] [FILE]
     * on the command line.
     * The utility application fetches the map from the Apache HTTPD
     * documentation website, and integrates its definitions with any further
     * specifications contained in the YAML file.
     *
     * DO NOT CHANGE THE MAPPING ARRAY MANUALLY.
     *
     * @internal
     *
     * @var MimeMap
     */
    // phpcs:disable
    protected static $map = array (
  't' =>
  array (
    'application/andrew-inset' =>
    array (
      'desc' =>
      array (
        0 => 'ATK inset',
        1 => 'ATK: Andrew Toolkit',
      ),
      'e' =>
      array (
        0 => 'ez',
      ),
    ),
    'application/annodex' =>
    array (
      'a' =>
      array (
        0 => 'application/x-annodex',
      ),
      'desc' =>
      array (
        0 => 'Annodex exchange format',
      ),
      'e' =>
      array (
        0 => 'anx',
      ),
    ),
    'application/appinstaller' =>
    array (
      'desc' =>
      array (
        0 => 'Windows app store installer',
      ),
      'e' =>
      array (
        0 => 'appinstaller',
      ),
    ),
    'application/applixware' =>
    array (
      'e' =>
      array (
        0 => 'aw',
      ),
    ),
    'application/appx' =>
    array (
      'desc' =>
      array (
        0 => 'Windows app store package',
      ),
      'e' =>
      array (
        0 => 'appx',
      ),
    ),
    'application/appxbundle' =>
    array (
      'desc' =>
      array (
        0 => 'Windows app store bundle',
      ),
      'e' =>
      array (
        0 => 'appxbundle',
      ),
    ),
    'application/atom+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Atom syndication feed',
      ),
      'e' =>
      array (
        0 => 'atom',
      ),
    ),
    'application/atomcat+xml' =>
    array (
      'e' =>
      array (
        0 => 'atomcat',
      ),
    ),
    'application/atomsvc+xml' =>
    array (
      'e' =>
      array (
        0 => 'atomsvc',
      ),
    ),
    'application/buildstream+yaml' =>
    array (
      'desc' =>
      array (
        0 => 'BuildStream element',
      ),
      'e' =>
      array (
        0 => 'bst',
      ),
    ),
    'application/cbor' =>
    array (
      'desc' =>
      array (
        0 => 'CBOR Data',
        1 => 'CBOR: Concise Binary Object Representation',
      ),
      'e' =>
      array (
        0 => 'cbor',
      ),
    ),
    'application/ccxml+xml' =>
    array (
      'e' =>
      array (
        0 => 'ccxml',
      ),
    ),
    'application/cdmi-capability' =>
    array (
      'e' =>
      array (
        0 => 'cdmia',
      ),
    ),
    'application/cdmi-container' =>
    array (
      'e' =>
      array (
        0 => 'cdmic',
      ),
    ),
    'application/cdmi-domain' =>
    array (
      'e' =>
      array (
        0 => 'cdmid',
      ),
    ),
    'application/cdmi-object' =>
    array (
      'e' =>
      array (
        0 => 'cdmio',
      ),
    ),
    'application/cdmi-queue' =>
    array (
      'e' =>
      array (
        0 => 'cdmiq',
      ),
    ),
    'application/cu-seeme' =>
    array (
      'e' =>
      array (
        0 => 'cu',
      ),
    ),
    'application/davmount+xml' =>
    array (
      'e' =>
      array (
        0 => 'davmount',
      ),
    ),
    'application/dicom' =>
    array (
      'desc' =>
      array (
        0 => 'DICOM image',
        1 => 'DICOM: Digital Imaging and Communications in Medicine',
      ),
      'e' =>
      array (
        0 => 'dcm',
      ),
    ),
    'application/docbook+xml' =>
    array (
      'a' =>
      array (
        0 => 'application/x-docbook+xml',
        1 => 'application/vnd.oasis.docbook+xml',
      ),
      'desc' =>
      array (
        0 => 'DocBook document',
      ),
      'e' =>
      array (
        0 => 'dbk',
        1 => 'docbook',
      ),
    ),
    'application/dssc+der' =>
    array (
      'e' =>
      array (
        0 => 'dssc',
      ),
    ),
    'application/dssc+xml' =>
    array (
      'e' =>
      array (
        0 => 'xdssc',
      ),
    ),
    'application/ecmascript' =>
    array (
      'a' =>
      array (
        0 => 'text/ecmascript',
      ),
      'desc' =>
      array (
        0 => 'ECMAScript program',
      ),
      'e' =>
      array (
        0 => 'ecma',
        1 => 'es',
      ),
    ),
    'application/efi' =>
    array (
      'desc' =>
      array (
        0 => 'EFI program',
        1 => 'EFI: Extensible Firmware Interface',
      ),
      'e' =>
      array (
        0 => 'efi',
      ),
    ),
    'application/emma+xml' =>
    array (
      'e' =>
      array (
        0 => 'emma',
      ),
    ),
    'application/epub+zip' =>
    array (
      'desc' =>
      array (
        0 => 'Electronic book document',
      ),
      'e' =>
      array (
        0 => 'epub',
      ),
    ),
    'application/exi' =>
    array (
      'e' =>
      array (
        0 => 'exi',
      ),
    ),
    'application/fits' =>
    array (
      'a' =>
      array (
        0 => 'image/x-fits',
        1 => 'image/fits',
      ),
      'desc' =>
      array (
        0 => 'FITS document',
        1 => 'FITS: Flexible Image Transport System',
      ),
      'e' =>
      array (
        0 => 'fits',
        1 => 'fit',
        2 => 'fts',
      ),
    ),
    'application/font-tdpfr' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.truedoc',
      ),
      'desc' =>
      array (
        0 => 'TDPFR font',
        1 => 'TDPFR: TrueDoc Portable Font Resource',
      ),
      'e' =>
      array (
        0 => 'pfr',
      ),
    ),
    'application/geo+json' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.geo+json',
      ),
      'desc' =>
      array (
        0 => 'GeoJSON geospatial data',
      ),
      'e' =>
      array (
        0 => 'geojson',
        1 => 'geo.json',
      ),
    ),
    'application/geopackage+sqlite3' =>
    array (
      'a' =>
      array (
        0 => 'application/x-geopackage',
      ),
      'desc' =>
      array (
        0 => 'GeoPackage geospatial database',
      ),
      'e' =>
      array (
        0 => 'gpkg',
        1 => 'sqlite',
      ),
    ),
    'application/gml+xml' =>
    array (
      'desc' =>
      array (
        0 => 'GML document',
        1 => 'GML: Geography Markup Language',
      ),
      'e' =>
      array (
        0 => 'gml',
      ),
    ),
    'application/gnunet-directory' =>
    array (
      'desc' =>
      array (
        0 => 'GNUnet search file',
      ),
      'e' =>
      array (
        0 => 'gnd',
      ),
    ),
    'application/gpx+xml' =>
    array (
      'a' =>
      array (
        0 => 'application/gpx',
        1 => 'application/x-gpx+xml',
        2 => 'application/x-gpx',
      ),
      'desc' =>
      array (
        0 => 'GPX geographic data',
        1 => 'GPX: GPS Exchange Format',
      ),
      'e' =>
      array (
        0 => 'gpx',
      ),
    ),
    'application/gxf' =>
    array (
      'e' =>
      array (
        0 => 'gxf',
      ),
    ),
    'application/gzip' =>
    array (
      'a' =>
      array (
        0 => 'application/x-gzip',
      ),
      'desc' =>
      array (
        0 => 'Gzip archive',
      ),
      'e' =>
      array (
        0 => 'gz',
      ),
    ),
    'application/har+json' =>
    array (
      'desc' =>
      array (
        0 => 'HTTP archive',
      ),
      'e' =>
      array (
        0 => 'har',
      ),
    ),
    'application/hta' =>
    array (
      'desc' =>
      array (
        0 => 'Windows HTML desktop application',
        1 => 'HTML: HyperText Markup Language',
      ),
      'e' =>
      array (
        0 => 'hta',
      ),
    ),
    'application/hyperstudio' =>
    array (
      'e' =>
      array (
        0 => 'stk',
      ),
    ),
    'application/illustrator' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.adobe.illustrator',
      ),
      'desc' =>
      array (
        0 => 'Adobe Illustrator document',
      ),
      'e' =>
      array (
        0 => 'ai',
      ),
    ),
    'application/inkml+xml' =>
    array (
      'e' =>
      array (
        0 => 'ink',
        1 => 'inkml',
      ),
    ),
    'application/ipfix' =>
    array (
      'e' =>
      array (
        0 => 'ipfix',
      ),
    ),
    'application/its+xml' =>
    array (
      'desc' =>
      array (
        0 => 'ITS translation file',
        1 => 'ITS: Internationalization Tag Set',
      ),
      'e' =>
      array (
        0 => 'its',
      ),
    ),
    'application/java-archive' =>
    array (
      'a' =>
      array (
        0 => 'application/x-jar',
        1 => 'application/x-java-archive',
      ),
      'desc' =>
      array (
        0 => 'Java archive',
      ),
      'e' =>
      array (
        0 => 'jar',
      ),
    ),
    'application/java-serialized-object' =>
    array (
      'e' =>
      array (
        0 => 'ser',
      ),
    ),
    'application/jrd+json' =>
    array (
      'desc' =>
      array (
        0 => 'JRD document',
        1 => 'JRD: JSON Resource Descriptor',
      ),
      'e' =>
      array (
        0 => 'jrd',
      ),
    ),
    'application/json' =>
    array (
      'desc' =>
      array (
        0 => 'JSON document',
        1 => 'JSON: JavaScript Object Notation',
      ),
      'e' =>
      array (
        0 => 'json',
      ),
    ),
    'application/json-patch+json' =>
    array (
      'desc' =>
      array (
        0 => 'JSON patch',
        1 => 'JSON: JavaScript Object Notation',
      ),
      'e' =>
      array (
        0 => 'json-patch',
      ),
    ),
    'application/json5' =>
    array (
      'desc' =>
      array (
        0 => 'JSON5 document',
        1 => 'JSON5: JavaScript Object Notation 5',
      ),
      'e' =>
      array (
        0 => 'json5',
        1 => 'sublime-build',
        2 => 'sublime-color-scheme',
        3 => 'sublime-commands',
        4 => 'sublime-completions',
        5 => 'sublime-file-icons',
        6 => 'sublime-keymap',
        7 => 'sublime-macro',
        8 => 'sublime-menu',
        9 => 'sublime-mousemap',
        10 => 'sublime-settings',
        11 => 'sublime-theme',
      ),
    ),
    'application/jsonml+json' =>
    array (
      'e' =>
      array (
        0 => 'jsonml',
      ),
    ),
    'application/ld+json' =>
    array (
      'desc' =>
      array (
        0 => 'JSON-LD document',
        1 => 'JSON-LD: JavaScript Object Notation for Linked Data',
      ),
      'e' =>
      array (
        0 => 'jsonld',
      ),
    ),
    'application/lost+xml' =>
    array (
      'e' =>
      array (
        0 => 'lostxml',
      ),
    ),
    'application/mac-binhex40' =>
    array (
      'desc' =>
      array (
        0 => 'Macintosh BinHex-encoded file',
      ),
      'e' =>
      array (
        0 => 'hqx',
      ),
    ),
    'application/mac-compactpro' =>
    array (
      'e' =>
      array (
        0 => 'cpt',
      ),
    ),
    'application/mads+xml' =>
    array (
      'e' =>
      array (
        0 => 'mads',
      ),
    ),
    'application/manifest+json' =>
    array (
      'desc' =>
      array (
        0 => 'Web application manifest',
      ),
      'e' =>
      array (
        0 => 'webmanifest',
      ),
    ),
    'application/marc' =>
    array (
      'e' =>
      array (
        0 => 'mrc',
      ),
    ),
    'application/marcxml+xml' =>
    array (
      'e' =>
      array (
        0 => 'mrcx',
      ),
    ),
    'application/mathematica' =>
    array (
      'a' =>
      array (
        0 => 'application/x-mathematica',
        1 => 'application/vnd.wolfram.mathematica',
      ),
      'desc' =>
      array (
        0 => 'Mathematica Notebook file',
      ),
      'e' =>
      array (
        0 => 'ma',
        1 => 'nb',
        2 => 'mb',
      ),
    ),
    'application/mathml+xml' =>
    array (
      'a' =>
      array (
        0 => 'text/mathml',
      ),
      'desc' =>
      array (
        0 => 'MathML document',
        1 => 'MathML: Mathematical Markup Language',
      ),
      'e' =>
      array (
        0 => 'mathml',
        1 => 'mml',
      ),
    ),
    'application/mbox' =>
    array (
      'desc' =>
      array (
        0 => 'Mailbox file',
      ),
      'e' =>
      array (
        0 => 'mbox',
      ),
    ),
    'application/mediaservercontrol+xml' =>
    array (
      'e' =>
      array (
        0 => 'mscml',
      ),
    ),
    'application/metalink+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Metalink file',
      ),
      'e' =>
      array (
        0 => 'metalink',
      ),
    ),
    'application/metalink4+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Metalink file',
      ),
      'e' =>
      array (
        0 => 'meta4',
      ),
    ),
    'application/mets+xml' =>
    array (
      'e' =>
      array (
        0 => 'mets',
      ),
    ),
    'application/microsoftpatch' =>
    array (
      'desc' =>
      array (
        0 => 'Windows Installer patch',
      ),
      'e' =>
      array (
        0 => 'msp',
      ),
    ),
    'application/microsoftupdate' =>
    array (
      'desc' =>
      array (
        0 => 'Windows Update package',
      ),
      'e' =>
      array (
        0 => 'msu',
      ),
    ),
    'application/mods+xml' =>
    array (
      'e' =>
      array (
        0 => 'mods',
      ),
    ),
    'application/mp21' =>
    array (
      'e' =>
      array (
        0 => 'm21',
        1 => 'mp21',
      ),
    ),
    'application/mp4' =>
    array (
      'e' =>
      array (
        0 => 'mp4s',
      ),
    ),
    'application/msix' =>
    array (
      'desc' =>
      array (
        0 => 'Windows app store package',
      ),
      'e' =>
      array (
        0 => 'msix',
      ),
    ),
    'application/msixbundle' =>
    array (
      'desc' =>
      array (
        0 => 'Windows app store bundle',
      ),
      'e' =>
      array (
        0 => 'msixbundle',
      ),
    ),
    'application/msword' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.ms-word',
        1 => 'application/x-msword',
        2 => 'zz-application/zz-winassoc-doc',
      ),
      'desc' =>
      array (
        0 => 'Word document',
      ),
      'e' =>
      array (
        0 => 'doc',
        1 => 'dot',
      ),
    ),
    'application/msword-template' =>
    array (
      'desc' =>
      array (
        0 => 'Word template',
      ),
      'e' =>
      array (
        0 => 'dot',
      ),
    ),
    'application/mxf' =>
    array (
      'desc' =>
      array (
        0 => 'MXF video',
        1 => 'MXF: Material Exchange Format',
      ),
      'e' =>
      array (
        0 => 'mxf',
      ),
    ),
    'application/octet-stream' =>
    array (
      'e' =>
      array (
        0 => 'bin',
        1 => 'dms',
        2 => 'lrf',
        3 => 'mar',
        4 => 'so',
        5 => 'dist',
        6 => 'distz',
        7 => 'pkg',
        8 => 'bpk',
        9 => 'dump',
        10 => 'elc',
        11 => 'deploy',
      ),
    ),
    'application/oda' =>
    array (
      'desc' =>
      array (
        0 => 'ODA document',
        1 => 'ODA: Office Document Architecture',
      ),
      'e' =>
      array (
        0 => 'oda',
      ),
    ),
    'application/oebps-package+xml' =>
    array (
      'e' =>
      array (
        0 => 'opf',
      ),
    ),
    'application/ogg' =>
    array (
      'a' =>
      array (
        0 => 'application/x-ogg',
      ),
      'desc' =>
      array (
        0 => 'Ogg multimedia file',
      ),
      'e' =>
      array (
        0 => 'ogx',
      ),
    ),
    'application/omdoc+xml' =>
    array (
      'e' =>
      array (
        0 => 'omdoc',
      ),
    ),
    'application/onenote' =>
    array (
      'e' =>
      array (
        0 => 'onetoc',
        1 => 'onetoc2',
        2 => 'onetmp',
        3 => 'onepkg',
      ),
    ),
    'application/ovf' =>
    array (
      'a' =>
      array (
        0 => 'application/x-virtualbox-ova',
      ),
      'desc' =>
      array (
        0 => 'OVF virtual appliance',
        1 => 'OVF: Open Virtualization Format',
      ),
      'e' =>
      array (
        0 => 'ova',
      ),
    ),
    'application/owl+xml' =>
    array (
      'desc' =>
      array (
        0 => 'OWL XML file',
        1 => 'OWL: Web Ontology Language',
      ),
      'e' =>
      array (
        0 => 'owx',
      ),
    ),
    'application/oxps' =>
    array (
      'desc' =>
      array (
        0 => 'OpenXPS document',
        1 => 'OpenXPS: Open XML Paper Specification',
      ),
      'e' =>
      array (
        0 => 'oxps',
      ),
    ),
    'application/patch-ops-error+xml' =>
    array (
      'e' =>
      array (
        0 => 'xer',
      ),
    ),
    'application/pclm' =>
    array (
      'desc' =>
      array (
        0 => 'PCLm document',
        1 => 'PCLm: Printer Command Language mobile',
      ),
      'e' =>
      array (
        0 => 'pclm',
      ),
    ),
    'application/pdf' =>
    array (
      'a' =>
      array (
        0 => 'application/x-pdf',
        1 => 'image/pdf',
        2 => 'application/acrobat',
        3 => 'application/nappdf',
      ),
      'desc' =>
      array (
        0 => 'PDF document',
        1 => 'PDF: Portable Document Format',
      ),
      'e' =>
      array (
        0 => 'pdf',
      ),
    ),
    'application/pgp-encrypted' =>
    array (
      'a' =>
      array (
        0 => 'application/pgp',
      ),
      'desc' =>
      array (
        0 => 'PGP/MIME-encrypted message header',
      ),
      'e' =>
      array (
        0 => 'pgp',
        1 => 'gpg',
        2 => 'asc',
      ),
    ),
    'application/pgp-keys' =>
    array (
      'desc' =>
      array (
        0 => 'PGP keys',
        1 => 'PGP: Pretty Good Privacy',
      ),
      'e' =>
      array (
        0 => 'skr',
        1 => 'pkr',
        2 => 'asc',
        3 => 'pgp',
        4 => 'gpg',
        5 => 'key',
      ),
    ),
    'application/pgp-signature' =>
    array (
      'desc' =>
      array (
        0 => 'Detached OpenPGP signature',
      ),
      'e' =>
      array (
        0 => 'asc',
        1 => 'sig',
        2 => 'pgp',
        3 => 'gpg',
      ),
    ),
    'application/pics-rules' =>
    array (
      'e' =>
      array (
        0 => 'prf',
      ),
    ),
    'application/pkcs10' =>
    array (
      'desc' =>
      array (
        0 => 'PKCS#10 certification request',
        1 => 'PKCS: Public-Key Cryptography Standards',
      ),
      'e' =>
      array (
        0 => 'p10',
        1 => 'csr',
        2 => 'der',
        3 => 'pem',
      ),
    ),
    'application/pkcs12' =>
    array (
      'a' =>
      array (
        0 => 'application/x-pkcs12',
      ),
      'desc' =>
      array (
        0 => 'PKCS#12 certificate bundle',
        1 => 'PKCS: Public-Key Cryptography Standards',
      ),
      'e' =>
      array (
        0 => 'der',
        1 => 'p12',
        2 => 'pem',
        3 => 'pfx',
      ),
    ),
    'application/pkcs7-mime' =>
    array (
      'desc' =>
      array (
        0 => 'PKCS#7 file',
        1 => 'PKCS: Public-Key Cryptography Standards',
      ),
      'e' =>
      array (
        0 => 'p7m',
        1 => 'p7c',
        2 => 'der',
        3 => 'p7z',
        4 => 'pem',
      ),
    ),
    'application/pkcs7-signature' =>
    array (
      'desc' =>
      array (
        0 => 'Detached S/MIME signature',
        1 => 'S/MIME: Secure/Multipurpose Internet Mail Extensions',
      ),
      'e' =>
      array (
        0 => 'p7s',
        1 => 'der',
        2 => 'pem',
      ),
    ),
    'application/pkcs8' =>
    array (
      'desc' =>
      array (
        0 => 'PKCS#8 private key',
        1 => 'PKCS: Public-Key Cryptography Standards',
      ),
      'e' =>
      array (
        0 => 'p8',
        1 => 'der',
        2 => 'key',
        3 => 'pem',
      ),
    ),
    'application/pkcs8-encrypted' =>
    array (
      'desc' =>
      array (
        0 => 'PKCS#8 private key (encrypted)',
        1 => 'PKCS: Public-Key Cryptography Standards',
      ),
      'e' =>
      array (
        0 => 'der',
        1 => 'p8e',
        2 => 'pem',
      ),
    ),
    'application/pkix-attr-cert' =>
    array (
      'e' =>
      array (
        0 => 'ac',
      ),
    ),
    'application/pkix-cert' =>
    array (
      'desc' =>
      array (
        0 => 'X.509 certificate',
      ),
      'e' =>
      array (
        0 => 'cer',
        1 => 'cert',
        2 => 'crt',
        3 => 'der',
        4 => 'pem',
      ),
    ),
    'application/pkix-crl' =>
    array (
      'desc' =>
      array (
        0 => 'Certificate revocation list',
      ),
      'e' =>
      array (
        0 => 'crl',
        1 => 'der',
        2 => 'pem',
      ),
    ),
    'application/pkix-pkipath' =>
    array (
      'desc' =>
      array (
        0 => 'PkiPath certification path',
      ),
      'e' =>
      array (
        0 => 'pkipath',
      ),
    ),
    'application/pkixcmp' =>
    array (
      'e' =>
      array (
        0 => 'pki',
      ),
    ),
    'application/pls+xml' =>
    array (
      'e' =>
      array (
        0 => 'pls',
      ),
    ),
    'application/postscript' =>
    array (
      'desc' =>
      array (
        0 => 'PostScript document',
      ),
      'e' =>
      array (
        0 => 'ai',
        1 => 'eps',
        2 => 'ps',
      ),
    ),
    'application/prs.cww' =>
    array (
      'e' =>
      array (
        0 => 'cww',
      ),
    ),
    'application/prs.plucker' =>
    array (
      'desc' =>
      array (
        0 => 'Plucker document',
      ),
      'e' =>
      array (
        0 => 'pdb',
      ),
    ),
    'application/pskc+xml' =>
    array (
      'e' =>
      array (
        0 => 'pskcxml',
      ),
    ),
    'application/ram' =>
    array (
      'desc' =>
      array (
        0 => 'RealMedia playlist',
      ),
      'e' =>
      array (
        0 => 'ram',
      ),
    ),
    'application/raml+yaml' =>
    array (
      'desc' =>
      array (
        0 => 'RAML document',
        1 => 'RAML: RESTful API Modeling Language',
      ),
      'e' =>
      array (
        0 => 'raml',
      ),
    ),
    'application/rdf+xml' =>
    array (
      'a' =>
      array (
        0 => 'text/rdf',
      ),
      'desc' =>
      array (
        0 => 'RDF file',
        1 => 'RDF: Resource Description Framework',
      ),
      'e' =>
      array (
        0 => 'rdf',
        1 => 'rdfs',
        2 => 'owl',
      ),
    ),
    'application/reginfo+xml' =>
    array (
      'e' =>
      array (
        0 => 'rif',
      ),
    ),
    'application/relax-ng-compact-syntax' =>
    array (
      'a' =>
      array (
        0 => 'application/x-rnc',
      ),
      'desc' =>
      array (
        0 => 'RELAX NG XML schema',
        1 => 'RELAX NG: REgular LAnguage for XML Next Generation',
      ),
      'e' =>
      array (
        0 => 'rnc',
      ),
    ),
    'application/resource-lists+xml' =>
    array (
      'e' =>
      array (
        0 => 'rl',
      ),
    ),
    'application/resource-lists-diff+xml' =>
    array (
      'e' =>
      array (
        0 => 'rld',
      ),
    ),
    'application/rls-services+xml' =>
    array (
      'e' =>
      array (
        0 => 'rs',
      ),
    ),
    'application/rpki-ghostbusters' =>
    array (
      'e' =>
      array (
        0 => 'gbr',
      ),
    ),
    'application/rpki-manifest' =>
    array (
      'e' =>
      array (
        0 => 'mft',
      ),
    ),
    'application/rpki-roa' =>
    array (
      'e' =>
      array (
        0 => 'roa',
      ),
    ),
    'application/rsd+xml' =>
    array (
      'e' =>
      array (
        0 => 'rsd',
      ),
    ),
    'application/rss+xml' =>
    array (
      'a' =>
      array (
        0 => 'text/rss',
      ),
      'desc' =>
      array (
        0 => 'RSS summary',
        1 => 'RSS: RDF Site Summary',
      ),
      'e' =>
      array (
        0 => 'rss',
      ),
    ),
    'application/rtf' =>
    array (
      'a' =>
      array (
        0 => 'text/rtf',
      ),
      'desc' =>
      array (
        0 => 'RTF document',
        1 => 'RTF: Rich Text Format',
      ),
      'e' =>
      array (
        0 => 'rtf',
      ),
    ),
    'application/sarif+json' =>
    array (
      'desc' =>
      array (
        0 => 'SARIF report',
        1 => 'SARIF: Static Analysis Results Interchange Format',
      ),
      'e' =>
      array (
        0 => 'sarif',
        1 => 'sarif.json',
      ),
    ),
    'application/sbml+xml' =>
    array (
      'e' =>
      array (
        0 => 'sbml',
      ),
    ),
    'application/schema+json' =>
    array (
      'desc' =>
      array (
        0 => 'JSON schema',
      ),
      'e' =>
      array (
        0 => 'json',
      ),
    ),
    'application/scvp-cv-request' =>
    array (
      'e' =>
      array (
        0 => 'scq',
      ),
    ),
    'application/scvp-cv-response' =>
    array (
      'e' =>
      array (
        0 => 'scs',
      ),
    ),
    'application/scvp-vp-request' =>
    array (
      'e' =>
      array (
        0 => 'spq',
      ),
    ),
    'application/scvp-vp-response' =>
    array (
      'e' =>
      array (
        0 => 'spp',
      ),
    ),
    'application/sdp' =>
    array (
      'a' =>
      array (
        0 => 'application/x-sdp',
        1 => 'application/vnd.sdp',
      ),
      'desc' =>
      array (
        0 => 'SDP multicast stream file',
        1 => 'SDP: Session Description Protocol',
      ),
      'e' =>
      array (
        0 => 'sdp',
      ),
    ),
    'application/set-payment-initiation' =>
    array (
      'e' =>
      array (
        0 => 'setpay',
      ),
    ),
    'application/set-registration-initiation' =>
    array (
      'e' =>
      array (
        0 => 'setreg',
      ),
    ),
    'application/shf+xml' =>
    array (
      'e' =>
      array (
        0 => 'shf',
      ),
    ),
    'application/sieve' =>
    array (
      'desc' =>
      array (
        0 => 'Sieve mail filter script',
      ),
      'e' =>
      array (
        0 => 'siv',
        1 => 'sieve',
      ),
    ),
    'application/smil+xml' =>
    array (
      'a' =>
      array (
        0 => 'application/smil',
      ),
      'desc' =>
      array (
        0 => 'SMIL document',
        1 => 'SMIL: Synchronized Multimedia Integration Language',
      ),
      'e' =>
      array (
        0 => 'smi',
        1 => 'smil',
        2 => 'sml',
        3 => 'kino',
      ),
    ),
    'application/sparql-query' =>
    array (
      'desc' =>
      array (
        0 => 'SPARQL query',
        1 => 'SPARQL: SPARQL Protocol and RDF Query Language',
      ),
      'e' =>
      array (
        0 => 'rq',
        1 => 'qs',
      ),
    ),
    'application/sparql-results+xml' =>
    array (
      'desc' =>
      array (
        0 => 'SPARQL query results',
        1 => 'SPARQL: SPARQL Protocol and RDF Query Language',
      ),
      'e' =>
      array (
        0 => 'srx',
      ),
    ),
    'application/spdx+json' =>
    array (
      'desc' =>
      array (
        0 => 'SPDX SBOM document',
        1 => 'SPDX SBOM: Software Package Data Exchange Software Bill Of Materials',
      ),
      'e' =>
      array (
        0 => 'spdx.json',
      ),
    ),
    'application/sql' =>
    array (
      'a' =>
      array (
        0 => 'text/x-sql',
      ),
      'desc' =>
      array (
        0 => 'SQL code',
      ),
      'e' =>
      array (
        0 => 'sql',
      ),
    ),
    'application/srgs' =>
    array (
      'e' =>
      array (
        0 => 'gram',
      ),
    ),
    'application/srgs+xml' =>
    array (
      'e' =>
      array (
        0 => 'grxml',
      ),
    ),
    'application/sru+xml' =>
    array (
      'e' =>
      array (
        0 => 'sru',
      ),
    ),
    'application/ssdl+xml' =>
    array (
      'e' =>
      array (
        0 => 'ssdl',
      ),
    ),
    'application/ssml+xml' =>
    array (
      'e' =>
      array (
        0 => 'ssml',
      ),
    ),
    'application/tei+xml' =>
    array (
      'e' =>
      array (
        0 => 'tei',
        1 => 'teicorpus',
      ),
    ),
    'application/texinfo' =>
    array (
      'a' =>
      array (
        0 => 'text/x-texinfo',
      ),
      'desc' =>
      array (
        0 => 'TeXInfo document',
      ),
      'e' =>
      array (
        0 => 'texi',
        1 => 'texinfo',
      ),
    ),
    'application/thraud+xml' =>
    array (
      'e' =>
      array (
        0 => 'tfi',
      ),
    ),
    'application/timestamped-data' =>
    array (
      'e' =>
      array (
        0 => 'tsd',
      ),
    ),
    'application/toml' =>
    array (
      'desc' =>
      array (
        0 => 'TOML document',
        1 => 'TOML: Tom\'s Obvious Minimal Language',
      ),
      'e' =>
      array (
        0 => 'toml',
      ),
    ),
    'application/trig' =>
    array (
      'a' =>
      array (
        0 => 'application/x-trig',
      ),
      'desc' =>
      array (
        0 => 'TriG RDF document',
        1 => 'TriG: TriG RDF Graph Triple Language',
      ),
      'e' =>
      array (
        0 => 'trig',
      ),
    ),
    'application/typescript' =>
    array (
      'desc' =>
      array (
        0 => 'TypeScript program',
      ),
      'e' =>
      array (
        0 => 'cts',
        1 => 'config.mts',
        2 => 'config.ts',
        3 => 'mts',
        4 => 'ts',
      ),
    ),
    'application/ubjson' =>
    array (
      'desc' =>
      array (
        0 => 'UBJSON document',
        1 => 'UBJSON: Universal Binary JavaScript Object Notation',
      ),
      'e' =>
      array (
        0 => 'ubj',
      ),
    ),
    'application/vnd.3gpp.pic-bw-large' =>
    array (
      'e' =>
      array (
        0 => 'plb',
      ),
    ),
    'application/vnd.3gpp.pic-bw-small' =>
    array (
      'e' =>
      array (
        0 => 'psb',
      ),
    ),
    'application/vnd.3gpp.pic-bw-var' =>
    array (
      'e' =>
      array (
        0 => 'pvb',
      ),
    ),
    'application/vnd.3gpp2.tcap' =>
    array (
      'e' =>
      array (
        0 => 'tcap',
      ),
    ),
    'application/vnd.3m.post-it-notes' =>
    array (
      'e' =>
      array (
        0 => 'pwn',
      ),
    ),
    'application/vnd.accpac.simply.aso' =>
    array (
      'e' =>
      array (
        0 => 'aso',
      ),
    ),
    'application/vnd.accpac.simply.imp' =>
    array (
      'e' =>
      array (
        0 => 'imp',
      ),
    ),
    'application/vnd.acucobol' =>
    array (
      'e' =>
      array (
        0 => 'acu',
      ),
    ),
    'application/vnd.acucorp' =>
    array (
      'e' =>
      array (
        0 => 'atc',
        1 => 'acutc',
      ),
    ),
    'application/vnd.adobe.air-application-installer-package+zip' =>
    array (
      'e' =>
      array (
        0 => 'air',
      ),
    ),
    'application/vnd.adobe.flash.movie' =>
    array (
      'a' =>
      array (
        0 => 'application/x-shockwave-flash',
        1 => 'application/futuresplash',
      ),
      'desc' =>
      array (
        0 => 'Shockwave Flash file',
      ),
      'e' =>
      array (
        0 => 'swf',
        1 => 'spl',
      ),
    ),
    'application/vnd.adobe.formscentral.fcdt' =>
    array (
      'e' =>
      array (
        0 => 'fcdt',
      ),
    ),
    'application/vnd.adobe.fxp' =>
    array (
      'e' =>
      array (
        0 => 'fxp',
        1 => 'fxpl',
      ),
    ),
    'application/vnd.adobe.xdp+xml' =>
    array (
      'e' =>
      array (
        0 => 'xdp',
      ),
    ),
    'application/vnd.adobe.xfdf' =>
    array (
      'e' =>
      array (
        0 => 'xfdf',
      ),
    ),
    'application/vnd.ahead.space' =>
    array (
      'e' =>
      array (
        0 => 'ahead',
      ),
    ),
    'application/vnd.airzip.filesecure.azf' =>
    array (
      'e' =>
      array (
        0 => 'azf',
      ),
    ),
    'application/vnd.airzip.filesecure.azs' =>
    array (
      'e' =>
      array (
        0 => 'azs',
      ),
    ),
    'application/vnd.amazon.ebook' =>
    array (
      'e' =>
      array (
        0 => 'azw',
      ),
    ),
    'application/vnd.amazon.mobi8-ebook' =>
    array (
      'a' =>
      array (
        0 => 'application/x-mobi8-ebook',
      ),
      'desc' =>
      array (
        0 => 'Kindle book document',
      ),
      'e' =>
      array (
        0 => 'azw3',
        1 => 'kfx',
      ),
    ),
    'application/vnd.americandynamics.acc' =>
    array (
      'e' =>
      array (
        0 => 'acc',
      ),
    ),
    'application/vnd.amiga.ami' =>
    array (
      'e' =>
      array (
        0 => 'ami',
      ),
    ),
    'application/vnd.android.app-bundle' =>
    array (
      'desc' =>
      array (
        0 => 'Android App Bundle',
      ),
      'e' =>
      array (
        0 => 'aab',
      ),
    ),
    'application/vnd.android.package-archive' =>
    array (
      'desc' =>
      array (
        0 => 'Android package',
      ),
      'e' =>
      array (
        0 => 'apk',
      ),
    ),
    'application/vnd.anser-web-certificate-issue-initiation' =>
    array (
      'e' =>
      array (
        0 => 'cii',
      ),
    ),
    'application/vnd.anser-web-funds-transfer-initiation' =>
    array (
      'e' =>
      array (
        0 => 'fti',
      ),
    ),
    'application/vnd.antix.game-component' =>
    array (
      'e' =>
      array (
        0 => 'atx',
      ),
    ),
    'application/vnd.apache.arrow.file' =>
    array (
      'desc' =>
      array (
        0 => 'Apache Arrow IPC file',
      ),
      'e' =>
      array (
        0 => 'arrow',
      ),
    ),
    'application/vnd.apache.arrow.stream' =>
    array (
      'desc' =>
      array (
        0 => 'Apache Arrow IPC stream',
      ),
      'e' =>
      array (
        0 => 'arrows',
      ),
    ),
    'application/vnd.apache.parquet' =>
    array (
      'a' =>
      array (
        0 => 'application/x-parquet',
      ),
      'desc' =>
      array (
        0 => 'Apache Parquet file',
      ),
      'e' =>
      array (
        0 => 'parquet',
      ),
    ),
    'application/vnd.appimage' =>
    array (
      'desc' =>
      array (
        0 => 'AppImage application bundle',
      ),
      'e' =>
      array (
        0 => 'appimage',
      ),
    ),
    'application/vnd.apple.installer+xml' =>
    array (
      'e' =>
      array (
        0 => 'mpkg',
      ),
    ),
    'application/vnd.apple.keynote' =>
    array (
      'a' =>
      array (
        0 => 'application/x-iwork-keynote-sffkey',
      ),
      'desc' =>
      array (
        0 => 'Apple Keynote 5 presentation',
      ),
      'e' =>
      array (
        0 => 'key',
      ),
    ),
    'application/vnd.apple.mpegurl' =>
    array (
      'desc' =>
      array (
        0 => 'Media playlist',
      ),
      'e' =>
      array (
        0 => 'm3u8',
        1 => 'm3u',
      ),
    ),
    'application/vnd.apple.numbers' =>
    array (
      'a' =>
      array (
        0 => 'application/x-iwork-numbers-sffnumbers',
      ),
      'desc' =>
      array (
        0 => 'Apple Numbers spreadsheet',
      ),
      'e' =>
      array (
        0 => 'numbers',
      ),
    ),
    'application/vnd.apple.pages' =>
    array (
      'a' =>
      array (
        0 => 'application/x-iwork-pages-sffpages',
      ),
      'desc' =>
      array (
        0 => 'Apple Pages document',
      ),
      'e' =>
      array (
        0 => 'pages',
      ),
    ),
    'application/vnd.apple.pkpass' =>
    array (
      'desc' =>
      array (
        0 => 'Apple Wallet pass',
      ),
      'e' =>
      array (
        0 => 'pkpass',
      ),
    ),
    'application/vnd.apple.pkpasses' =>
    array (
      'desc' =>
      array (
        0 => 'Apple Wallet passes bundle',
      ),
      'e' =>
      array (
        0 => 'pkpasses',
      ),
    ),
    'application/vnd.aristanetworks.swi' =>
    array (
      'e' =>
      array (
        0 => 'swi',
      ),
    ),
    'application/vnd.astraea-software.iota' =>
    array (
      'e' =>
      array (
        0 => 'iota',
      ),
    ),
    'application/vnd.audiograph' =>
    array (
      'e' =>
      array (
        0 => 'aep',
      ),
    ),
    'application/vnd.blueice.multipass' =>
    array (
      'e' =>
      array (
        0 => 'mpm',
      ),
    ),
    'application/vnd.bmi' =>
    array (
      'e' =>
      array (
        0 => 'bmi',
      ),
    ),
    'application/vnd.businessobjects' =>
    array (
      'e' =>
      array (
        0 => 'rep',
      ),
    ),
    'application/vnd.bzip3' =>
    array (
      'a' =>
      array (
        0 => 'application/x-bzip3',
      ),
      'desc' =>
      array (
        0 => 'Bzip3 archive',
      ),
      'e' =>
      array (
        0 => 'bz3',
      ),
    ),
    'application/vnd.chemdraw+xml' =>
    array (
      'e' =>
      array (
        0 => 'cdxml',
      ),
    ),
    'application/vnd.chess-pgn' =>
    array (
      'a' =>
      array (
        0 => 'application/x-chess-pgn',
      ),
      'desc' =>
      array (
        0 => 'PGN chess game notation',
        1 => 'PGN: Portable Game Notation',
      ),
      'e' =>
      array (
        0 => 'pgn',
      ),
    ),
    'application/vnd.chipnuts.karaoke-mmd' =>
    array (
      'e' =>
      array (
        0 => 'mmd',
      ),
    ),
    'application/vnd.cinderella' =>
    array (
      'e' =>
      array (
        0 => 'cdy',
      ),
    ),
    'application/vnd.claymore' =>
    array (
      'e' =>
      array (
        0 => 'cla',
      ),
    ),
    'application/vnd.cloanto.rp9' =>
    array (
      'e' =>
      array (
        0 => 'rp9',
      ),
    ),
    'application/vnd.clonk.c4group' =>
    array (
      'e' =>
      array (
        0 => 'c4g',
        1 => 'c4d',
        2 => 'c4f',
        3 => 'c4p',
        4 => 'c4u',
      ),
    ),
    'application/vnd.cluetrust.cartomobile-config' =>
    array (
      'e' =>
      array (
        0 => 'c11amc',
      ),
    ),
    'application/vnd.cluetrust.cartomobile-config-pkg' =>
    array (
      'e' =>
      array (
        0 => 'c11amz',
      ),
    ),
    'application/vnd.coffeescript' =>
    array (
      'desc' =>
      array (
        0 => 'CoffeeScript document',
      ),
      'e' =>
      array (
        0 => 'coffee',
      ),
    ),
    'application/vnd.comicbook+zip' =>
    array (
      'a' =>
      array (
        0 => 'application/x-cbz',
      ),
      'desc' =>
      array (
        0 => 'Comic book archive (zip container)',
      ),
      'e' =>
      array (
        0 => 'cbz',
      ),
    ),
    'application/vnd.comicbook-rar' =>
    array (
      'a' =>
      array (
        0 => 'application/x-cbr',
      ),
      'desc' =>
      array (
        0 => 'Comic book archive (rar container)',
      ),
      'e' =>
      array (
        0 => 'cbr',
        1 => 'cba',
      ),
    ),
    'application/vnd.commonspace' =>
    array (
      'e' =>
      array (
        0 => 'csp',
      ),
    ),
    'application/vnd.contact.cmsg' =>
    array (
      'e' =>
      array (
        0 => 'cdbcmsg',
      ),
    ),
    'application/vnd.corel-draw' =>
    array (
      'a' =>
      array (
        0 => 'application/cdr',
        1 => 'application/coreldraw',
        2 => 'application/x-cdr',
        3 => 'application/x-coreldraw',
        4 => 'image/cdr',
        5 => 'image/x-cdr',
        6 => 'zz-application/zz-winassoc-cdr',
      ),
      'desc' =>
      array (
        0 => 'Corel Draw drawing',
      ),
      'e' =>
      array (
        0 => 'cdr',
      ),
    ),
    'application/vnd.cosmocaller' =>
    array (
      'e' =>
      array (
        0 => 'cmc',
      ),
    ),
    'application/vnd.crick.clicker' =>
    array (
      'e' =>
      array (
        0 => 'clkx',
      ),
    ),
    'application/vnd.crick.clicker.keyboard' =>
    array (
      'e' =>
      array (
        0 => 'clkk',
      ),
    ),
    'application/vnd.crick.clicker.palette' =>
    array (
      'e' =>
      array (
        0 => 'clkp',
      ),
    ),
    'application/vnd.crick.clicker.template' =>
    array (
      'e' =>
      array (
        0 => 'clkt',
      ),
    ),
    'application/vnd.crick.clicker.wordbank' =>
    array (
      'e' =>
      array (
        0 => 'clkw',
      ),
    ),
    'application/vnd.criticaltools.wbs+xml' =>
    array (
      'e' =>
      array (
        0 => 'wbs',
      ),
    ),
    'application/vnd.ctc-posml' =>
    array (
      'e' =>
      array (
        0 => 'pml',
      ),
    ),
    'application/vnd.cups-ppd' =>
    array (
      'desc' =>
      array (
        0 => 'PostScript printer description',
      ),
      'e' =>
      array (
        0 => 'ppd',
      ),
    ),
    'application/vnd.curl.car' =>
    array (
      'e' =>
      array (
        0 => 'car',
      ),
    ),
    'application/vnd.curl.pcurl' =>
    array (
      'e' =>
      array (
        0 => 'pcurl',
      ),
    ),
    'application/vnd.cyclonedx+json' =>
    array (
      'desc' =>
      array (
        0 => 'CycloneDX BOM document',
        1 => 'BOM: Bill Of Materials',
      ),
      'e' =>
      array (
        0 => 'cdx.json',
      ),
    ),
    'application/vnd.cyclonedx+xml' =>
    array (
      'desc' =>
      array (
        0 => 'CycloneDX BOM document',
        1 => 'BOM: Bill Of Materials',
      ),
      'e' =>
      array (
        0 => 'cdx.xml',
      ),
    ),
    'application/vnd.dart' =>
    array (
      'a' =>
      array (
        0 => 'text/x-dart',
      ),
      'desc' =>
      array (
        0 => 'Dart source code',
      ),
      'e' =>
      array (
        0 => 'dart',
      ),
    ),
    'application/vnd.data-vision.rdz' =>
    array (
      'e' =>
      array (
        0 => 'rdz',
      ),
    ),
    'application/vnd.dbf' =>
    array (
      'a' =>
      array (
        0 => 'application/dbase',
        1 => 'application/dbf',
        2 => 'application/x-dbase',
        3 => 'application/x-dbf',
      ),
      'desc' =>
      array (
        0 => 'Xbase document',
      ),
      'e' =>
      array (
        0 => 'dbf',
      ),
    ),
    'application/vnd.debian.binary-package' =>
    array (
      'a' =>
      array (
        0 => 'application/x-deb',
        1 => 'application/x-debian-package',
      ),
      'desc' =>
      array (
        0 => 'Debian package',
      ),
      'e' =>
      array (
        0 => 'deb',
        1 => 'udeb',
      ),
    ),
    'application/vnd.dece.data' =>
    array (
      'e' =>
      array (
        0 => 'uvf',
        1 => 'uvvf',
        2 => 'uvd',
        3 => 'uvvd',
      ),
    ),
    'application/vnd.dece.ttml+xml' =>
    array (
      'e' =>
      array (
        0 => 'uvt',
        1 => 'uvvt',
      ),
    ),
    'application/vnd.dece.unspecified' =>
    array (
      'e' =>
      array (
        0 => 'uvx',
        1 => 'uvvx',
      ),
    ),
    'application/vnd.dece.zip' =>
    array (
      'e' =>
      array (
        0 => 'uvz',
        1 => 'uvvz',
      ),
    ),
    'application/vnd.denovo.fcselayout-link' =>
    array (
      'e' =>
      array (
        0 => 'fe_launch',
      ),
    ),
    'application/vnd.dna' =>
    array (
      'e' =>
      array (
        0 => 'dna',
      ),
    ),
    'application/vnd.dolby.mlp' =>
    array (
      'e' =>
      array (
        0 => 'mlp',
      ),
    ),
    'application/vnd.dpgraph' =>
    array (
      'e' =>
      array (
        0 => 'dpg',
      ),
    ),
    'application/vnd.drawoble.drawing+zip' =>
    array (
      'desc' =>
      array (
        0 => 'Drawoble drawing',
      ),
      'e' =>
      array (
        0 => 'drawo',
      ),
    ),
    'application/vnd.dreamfactory' =>
    array (
      'e' =>
      array (
        0 => 'dfac',
      ),
    ),
    'application/vnd.ds-keypoint' =>
    array (
      'e' =>
      array (
        0 => 'kpxx',
      ),
    ),
    'application/vnd.dvb.ait' =>
    array (
      'e' =>
      array (
        0 => 'ait',
      ),
    ),
    'application/vnd.dvb.service' =>
    array (
      'e' =>
      array (
        0 => 'svc',
      ),
    ),
    'application/vnd.dynageo' =>
    array (
      'e' =>
      array (
        0 => 'geo',
      ),
    ),
    'application/vnd.ecowin.chart' =>
    array (
      'e' =>
      array (
        0 => 'mag',
      ),
    ),
    'application/vnd.efi.img' =>
    array (
      'a' =>
      array (
        0 => 'application/x-raw-disk-image',
      ),
      'desc' =>
      array (
        0 => 'Raw disk image',
      ),
      'e' =>
      array (
        0 => 'raw-disk-image',
        1 => 'img',
        2 => 'raw',
      ),
    ),
    'application/vnd.efi.iso' =>
    array (
      'a' =>
      array (
        0 => 'application/x-cd-image',
        1 => 'application/x-iso9660-image',
      ),
      'desc' =>
      array (
        0 => 'Raw CD image',
      ),
      'e' =>
      array (
        0 => 'iso',
        1 => 'iso9660',
      ),
    ),
    'application/vnd.emusic-emusic_package' =>
    array (
      'desc' =>
      array (
        0 => 'eMusic download package',
      ),
      'e' =>
      array (
        0 => 'emp',
      ),
    ),
    'application/vnd.enliven' =>
    array (
      'e' =>
      array (
        0 => 'nml',
      ),
    ),
    'application/vnd.epson.esf' =>
    array (
      'e' =>
      array (
        0 => 'esf',
      ),
    ),
    'application/vnd.epson.msf' =>
    array (
      'e' =>
      array (
        0 => 'msf',
      ),
    ),
    'application/vnd.epson.quickanime' =>
    array (
      'e' =>
      array (
        0 => 'qam',
      ),
    ),
    'application/vnd.epson.salt' =>
    array (
      'e' =>
      array (
        0 => 'slt',
      ),
    ),
    'application/vnd.epson.ssf' =>
    array (
      'e' =>
      array (
        0 => 'ssf',
      ),
    ),
    'application/vnd.eszigno3+xml' =>
    array (
      'e' =>
      array (
        0 => 'es3',
        1 => 'et3',
      ),
    ),
    'application/vnd.ezpix-album' =>
    array (
      'e' =>
      array (
        0 => 'ez2',
      ),
    ),
    'application/vnd.ezpix-package' =>
    array (
      'e' =>
      array (
        0 => 'ez3',
      ),
    ),
    'application/vnd.fdf' =>
    array (
      'e' =>
      array (
        0 => 'fdf',
      ),
    ),
    'application/vnd.fdsn.mseed' =>
    array (
      'e' =>
      array (
        0 => 'mseed',
      ),
    ),
    'application/vnd.fdsn.seed' =>
    array (
      'e' =>
      array (
        0 => 'seed',
        1 => 'dataless',
      ),
    ),
    'application/vnd.fgb' =>
    array (
      'a' =>
      array (
        0 => 'application/flatgeobuf',
        1 => 'application/vnd.flatgeobuf',
      ),
      'desc' =>
      array (
        0 => 'FlatGeobuf geographic data',
      ),
      'e' =>
      array (
        0 => 'fgb',
      ),
    ),
    'application/vnd.fiduswriter+zip' =>
    array (
      'a' =>
      array (
        0 => 'application/fidus+zip',
      ),
      'desc' =>
      array (
        0 => 'Fidus Writer document',
      ),
      'e' =>
      array (
        0 => 'fidus',
      ),
    ),
    'application/vnd.fiduswriter.book+zip' =>
    array (
      'a' =>
      array (
        0 => 'application/fidusbook+zip',
      ),
      'desc' =>
      array (
        0 => 'Fidus Writer book',
      ),
      'e' =>
      array (
        0 => 'fidusbook',
      ),
    ),
    'application/vnd.fiduswriter.template+zip' =>
    array (
      'a' =>
      array (
        0 => 'application/fidustemplate+zip',
      ),
      'desc' =>
      array (
        0 => 'Fidus Writer document template',
      ),
      'e' =>
      array (
        0 => 'fidustemplate',
      ),
    ),
    'application/vnd.flatpak' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.xdgapp',
      ),
      'desc' =>
      array (
        0 => 'Flatpak application bundle',
      ),
      'e' =>
      array (
        0 => 'flatpak',
        1 => 'xdgapp',
      ),
    ),
    'application/vnd.flatpak.ref' =>
    array (
      'desc' =>
      array (
        0 => 'Flatpak repository reference',
      ),
      'e' =>
      array (
        0 => 'flatpakref',
      ),
    ),
    'application/vnd.flatpak.repo' =>
    array (
      'desc' =>
      array (
        0 => 'Flatpak repository description',
      ),
      'e' =>
      array (
        0 => 'flatpakrepo',
      ),
    ),
    'application/vnd.flographit' =>
    array (
      'e' =>
      array (
        0 => 'gph',
      ),
    ),
    'application/vnd.fluxtime.clip' =>
    array (
      'e' =>
      array (
        0 => 'ftc',
      ),
    ),
    'application/vnd.framemaker' =>
    array (
      'a' =>
      array (
        0 => 'application/x-frame',
      ),
      'desc' =>
      array (
        0 => 'Adobe FrameMaker document',
      ),
      'e' =>
      array (
        0 => 'fm',
        1 => 'frame',
        2 => 'maker',
        3 => 'book',
      ),
    ),
    'application/vnd.frogans.fnc' =>
    array (
      'e' =>
      array (
        0 => 'fnc',
      ),
    ),
    'application/vnd.frogans.ltf' =>
    array (
      'e' =>
      array (
        0 => 'ltf',
      ),
    ),
    'application/vnd.fsc.weblaunch' =>
    array (
      'e' =>
      array (
        0 => 'fsc',
      ),
    ),
    'application/vnd.fujitsu.oasys' =>
    array (
      'e' =>
      array (
        0 => 'oas',
      ),
    ),
    'application/vnd.fujitsu.oasys2' =>
    array (
      'e' =>
      array (
        0 => 'oa2',
      ),
    ),
    'application/vnd.fujitsu.oasys3' =>
    array (
      'e' =>
      array (
        0 => 'oa3',
      ),
    ),
    'application/vnd.fujitsu.oasysgp' =>
    array (
      'e' =>
      array (
        0 => 'fg5',
      ),
    ),
    'application/vnd.fujitsu.oasysprs' =>
    array (
      'e' =>
      array (
        0 => 'bh2',
      ),
    ),
    'application/vnd.fujixerox.ddd' =>
    array (
      'e' =>
      array (
        0 => 'ddd',
      ),
    ),
    'application/vnd.fujixerox.docuworks' =>
    array (
      'e' =>
      array (
        0 => 'xdw',
      ),
    ),
    'application/vnd.fujixerox.docuworks.binder' =>
    array (
      'e' =>
      array (
        0 => 'xbd',
      ),
    ),
    'application/vnd.fuzzysheet' =>
    array (
      'e' =>
      array (
        0 => 'fzs',
      ),
    ),
    'application/vnd.genomatix.tuxedo' =>
    array (
      'e' =>
      array (
        0 => 'txd',
      ),
    ),
    'application/vnd.geogebra.file' =>
    array (
      'e' =>
      array (
        0 => 'ggb',
      ),
    ),
    'application/vnd.geogebra.slides' =>
    array (
      'e' =>
      array (
        0 => 'ggs',
      ),
    ),
    'application/vnd.geogebra.tool' =>
    array (
      'e' =>
      array (
        0 => 'ggt',
      ),
    ),
    'application/vnd.geometry-explorer' =>
    array (
      'e' =>
      array (
        0 => 'gex',
        1 => 'gre',
      ),
    ),
    'application/vnd.geonext' =>
    array (
      'e' =>
      array (
        0 => 'gxt',
      ),
    ),
    'application/vnd.geoplan' =>
    array (
      'e' =>
      array (
        0 => 'g2w',
      ),
    ),
    'application/vnd.geospace' =>
    array (
      'e' =>
      array (
        0 => 'g3w',
      ),
    ),
    'application/vnd.gerber' =>
    array (
      'a' =>
      array (
        0 => 'application/x-gerber',
        1 => 'application/vnd.rs-274x',
      ),
      'desc' =>
      array (
        0 => 'Gerber file',
      ),
      'e' =>
      array (
        0 => 'gbr',
      ),
    ),
    'application/vnd.gmx' =>
    array (
      'e' =>
      array (
        0 => 'gmx',
      ),
    ),
    'application/vnd.godot.resource.binary' =>
    array (
      'desc' =>
      array (
        0 => 'Godot Engine binary resource',
      ),
      'e' =>
      array (
        0 => 'res',
      ),
    ),
    'application/vnd.godot.resource.text' =>
    array (
      'desc' =>
      array (
        0 => 'Godot Engine text resource',
      ),
      'e' =>
      array (
        0 => 'tres',
      ),
    ),
    'application/vnd.google-earth.kml+xml' =>
    array (
      'desc' =>
      array (
        0 => 'KML geographic data',
        1 => 'KML: Keyhole Markup Language',
      ),
      'e' =>
      array (
        0 => 'kml',
      ),
    ),
    'application/vnd.google-earth.kmz' =>
    array (
      'desc' =>
      array (
        0 => 'KML geographic compressed data',
        1 => 'KML: Keyhole Markup Language',
      ),
      'e' =>
      array (
        0 => 'kmz',
      ),
    ),
    'application/vnd.grafeq' =>
    array (
      'e' =>
      array (
        0 => 'gqf',
        1 => 'gqs',
      ),
    ),
    'application/vnd.groove-account' =>
    array (
      'e' =>
      array (
        0 => 'gac',
      ),
    ),
    'application/vnd.groove-help' =>
    array (
      'e' =>
      array (
        0 => 'ghf',
      ),
    ),
    'application/vnd.groove-identity-message' =>
    array (
      'e' =>
      array (
        0 => 'gim',
      ),
    ),
    'application/vnd.groove-injector' =>
    array (
      'e' =>
      array (
        0 => 'grv',
      ),
    ),
    'application/vnd.groove-tool-message' =>
    array (
      'e' =>
      array (
        0 => 'gtm',
      ),
    ),
    'application/vnd.groove-tool-template' =>
    array (
      'e' =>
      array (
        0 => 'tpl',
      ),
    ),
    'application/vnd.groove-vcard' =>
    array (
      'e' =>
      array (
        0 => 'vcg',
      ),
    ),
    'application/vnd.hal+xml' =>
    array (
      'e' =>
      array (
        0 => 'hal',
      ),
    ),
    'application/vnd.handheld-entertainment+xml' =>
    array (
      'e' =>
      array (
        0 => 'zmm',
      ),
    ),
    'application/vnd.hbci' =>
    array (
      'e' =>
      array (
        0 => 'hbci',
      ),
    ),
    'application/vnd.hhe.lesson-player' =>
    array (
      'e' =>
      array (
        0 => 'les',
      ),
    ),
    'application/vnd.hp-hpgl' =>
    array (
      'desc' =>
      array (
        0 => 'HPGL file',
        1 => 'HPGL: HP Graphics Language',
      ),
      'e' =>
      array (
        0 => 'hpgl',
      ),
    ),
    'application/vnd.hp-hpid' =>
    array (
      'e' =>
      array (
        0 => 'hpid',
      ),
    ),
    'application/vnd.hp-hps' =>
    array (
      'e' =>
      array (
        0 => 'hps',
      ),
    ),
    'application/vnd.hp-jlyt' =>
    array (
      'e' =>
      array (
        0 => 'jlt',
      ),
    ),
    'application/vnd.hp-pcl' =>
    array (
      'desc' =>
      array (
        0 => 'PCL file',
        1 => 'PCL: HP Printer Control Language',
      ),
      'e' =>
      array (
        0 => 'pcl',
      ),
    ),
    'application/vnd.hp-pclxl' =>
    array (
      'e' =>
      array (
        0 => 'pclxl',
      ),
    ),
    'application/vnd.hydrostatix.sof-data' =>
    array (
      'e' =>
      array (
        0 => 'sfd-hdstx',
      ),
    ),
    'application/vnd.ibm.minipay' =>
    array (
      'e' =>
      array (
        0 => 'mpy',
      ),
    ),
    'application/vnd.ibm.modcap' =>
    array (
      'e' =>
      array (
        0 => 'afp',
        1 => 'listafp',
        2 => 'list3820',
      ),
    ),
    'application/vnd.ibm.rights-management' =>
    array (
      'e' =>
      array (
        0 => 'irm',
      ),
    ),
    'application/vnd.ibm.secure-container' =>
    array (
      'e' =>
      array (
        0 => 'sc',
      ),
    ),
    'application/vnd.iccprofile' =>
    array (
      'desc' =>
      array (
        0 => 'ICC profile',
        1 => 'ICC: International Color Consortium',
      ),
      'e' =>
      array (
        0 => 'icc',
        1 => 'icm',
      ),
    ),
    'application/vnd.igloader' =>
    array (
      'e' =>
      array (
        0 => 'igl',
      ),
    ),
    'application/vnd.immervision-ivp' =>
    array (
      'e' =>
      array (
        0 => 'ivp',
      ),
    ),
    'application/vnd.immervision-ivu' =>
    array (
      'e' =>
      array (
        0 => 'ivu',
      ),
    ),
    'application/vnd.insors.igm' =>
    array (
      'e' =>
      array (
        0 => 'igm',
      ),
    ),
    'application/vnd.intercon.formnet' =>
    array (
      'e' =>
      array (
        0 => 'xpw',
        1 => 'xpx',
      ),
    ),
    'application/vnd.intergeo' =>
    array (
      'e' =>
      array (
        0 => 'i2g',
      ),
    ),
    'application/vnd.intu.qbo' =>
    array (
      'e' =>
      array (
        0 => 'qbo',
      ),
    ),
    'application/vnd.intu.qfx' =>
    array (
      'e' =>
      array (
        0 => 'qfx',
      ),
    ),
    'application/vnd.ipld.car' =>
    array (
      'desc' =>
      array (
        0 => 'Archive used for storing and transporting IPLD (InterPlanetary Linked Data)',
        1 => 'CAR: Content Addressable aRchive',
      ),
      'e' =>
      array (
        0 => 'car',
      ),
    ),
    'application/vnd.ipunplugged.rcprofile' =>
    array (
      'e' =>
      array (
        0 => 'rcprofile',
      ),
    ),
    'application/vnd.irepository.package+xml' =>
    array (
      'e' =>
      array (
        0 => 'irp',
      ),
    ),
    'application/vnd.is-xpr' =>
    array (
      'e' =>
      array (
        0 => 'xpr',
      ),
    ),
    'application/vnd.isac.fcs' =>
    array (
      'e' =>
      array (
        0 => 'fcs',
      ),
    ),
    'application/vnd.jam' =>
    array (
      'e' =>
      array (
        0 => 'jam',
      ),
    ),
    'application/vnd.jcp.javame.midlet-rms' =>
    array (
      'e' =>
      array (
        0 => 'rms',
      ),
    ),
    'application/vnd.jgraph.mxfile' =>
    array (
      'a' =>
      array (
        0 => 'application/x-drawio',
      ),
      'desc' =>
      array (
        0 => 'draw.io diagram',
      ),
      'e' =>
      array (
        0 => 'drawio',
      ),
    ),
    'application/vnd.jisp' =>
    array (
      'e' =>
      array (
        0 => 'jisp',
      ),
    ),
    'application/vnd.joost.joda-archive' =>
    array (
      'e' =>
      array (
        0 => 'joda',
      ),
    ),
    'application/vnd.jupyter' =>
    array (
      'a' =>
      array (
        0 => 'application/x-ipynb+json',
      ),
      'desc' =>
      array (
        0 => 'Jupyter notebook document',
      ),
      'e' =>
      array (
        0 => 'ipynb',
      ),
    ),
    'application/vnd.kahootz' =>
    array (
      'e' =>
      array (
        0 => 'ktz',
        1 => 'ktr',
      ),
    ),
    'application/vnd.kde.karbon' =>
    array (
      'desc' =>
      array (
        0 => 'Karbon14 1.2+ drawing',
      ),
      'e' =>
      array (
        0 => 'karbon',
      ),
    ),
    'application/vnd.kde.kchart' =>
    array (
      'desc' =>
      array (
        0 => 'KChart 1.2+ chart',
      ),
      'e' =>
      array (
        0 => 'chrt',
      ),
    ),
    'application/vnd.kde.kformula' =>
    array (
      'desc' =>
      array (
        0 => 'KFormula 1.2+ formula',
      ),
      'e' =>
      array (
        0 => 'kfo',
      ),
    ),
    'application/vnd.kde.kivio' =>
    array (
      'desc' =>
      array (
        0 => 'Kivio 1.2+ flowchart',
      ),
      'e' =>
      array (
        0 => 'flw',
      ),
    ),
    'application/vnd.kde.kontour' =>
    array (
      'desc' =>
      array (
        0 => 'Kontour 1.2+ drawing',
      ),
      'e' =>
      array (
        0 => 'kon',
      ),
    ),
    'application/vnd.kde.kpresenter' =>
    array (
      'desc' =>
      array (
        0 => 'KPresenter 1.2+ presentation',
      ),
      'e' =>
      array (
        0 => 'kpr',
        1 => 'kpt',
      ),
    ),
    'application/vnd.kde.kspread' =>
    array (
      'desc' =>
      array (
        0 => 'KSpread 1.2+ spreadsheet',
      ),
      'e' =>
      array (
        0 => 'ksp',
      ),
    ),
    'application/vnd.kde.kword' =>
    array (
      'desc' =>
      array (
        0 => 'KWord 1.2+ document',
      ),
      'e' =>
      array (
        0 => 'kwd',
        1 => 'kwt',
      ),
    ),
    'application/vnd.kenameaapp' =>
    array (
      'e' =>
      array (
        0 => 'htke',
      ),
    ),
    'application/vnd.kidspiration' =>
    array (
      'e' =>
      array (
        0 => 'kia',
      ),
    ),
    'application/vnd.kinar' =>
    array (
      'e' =>
      array (
        0 => 'kne',
        1 => 'knp',
      ),
    ),
    'application/vnd.koan' =>
    array (
      'e' =>
      array (
        0 => 'skp',
        1 => 'skd',
        2 => 'skt',
        3 => 'skm',
      ),
    ),
    'application/vnd.kodak-descriptor' =>
    array (
      'e' =>
      array (
        0 => 'sse',
      ),
    ),
    'application/vnd.las.las+xml' =>
    array (
      'e' =>
      array (
        0 => 'lasxml',
      ),
    ),
    'application/vnd.llamagraphics.life-balance.desktop' =>
    array (
      'e' =>
      array (
        0 => 'lbd',
      ),
    ),
    'application/vnd.llamagraphics.life-balance.exchange+xml' =>
    array (
      'e' =>
      array (
        0 => 'lbe',
      ),
    ),
    'application/vnd.lotus-1-2-3' =>
    array (
      'a' =>
      array (
        0 => 'application/x-lotus123',
        1 => 'application/x-123',
        2 => 'application/lotus123',
        3 => 'application/wk1',
        4 => 'zz-application/zz-winassoc-123',
      ),
      'desc' =>
      array (
        0 => 'Lotus 1-2-3 spreadsheet',
      ),
      'e' =>
      array (
        0 => '123',
        1 => 'wk1',
        2 => 'wk3',
        3 => 'wk4',
        4 => 'wks',
      ),
    ),
    'application/vnd.lotus-approach' =>
    array (
      'e' =>
      array (
        0 => 'apr',
      ),
    ),
    'application/vnd.lotus-freelance' =>
    array (
      'e' =>
      array (
        0 => 'pre',
      ),
    ),
    'application/vnd.lotus-notes' =>
    array (
      'e' =>
      array (
        0 => 'nsf',
      ),
    ),
    'application/vnd.lotus-organizer' =>
    array (
      'e' =>
      array (
        0 => 'org',
      ),
    ),
    'application/vnd.lotus-screencam' =>
    array (
      'e' =>
      array (
        0 => 'scm',
      ),
    ),
    'application/vnd.lotus-wordpro' =>
    array (
      'desc' =>
      array (
        0 => 'Lotus Word Pro document',
      ),
      'e' =>
      array (
        0 => 'lwp',
      ),
    ),
    'application/vnd.macports.portpkg' =>
    array (
      'e' =>
      array (
        0 => 'portpkg',
      ),
    ),
    'application/vnd.mapbox-vector-tile' =>
    array (
      'desc' =>
      array (
        0 => 'Mapbox vector tile',
      ),
      'e' =>
      array (
        0 => 'mvt',
      ),
    ),
    'application/vnd.maxmind.maxmind-db' =>
    array (
      'desc' =>
      array (
        0 => 'MaxMind DB database',
      ),
      'e' =>
      array (
        0 => 'mmdb',
      ),
    ),
    'application/vnd.mcd' =>
    array (
      'e' =>
      array (
        0 => 'mcd',
      ),
    ),
    'application/vnd.medcalcdata' =>
    array (
      'e' =>
      array (
        0 => 'mc1',
      ),
    ),
    'application/vnd.mediastation.cdkey' =>
    array (
      'e' =>
      array (
        0 => 'cdkey',
      ),
    ),
    'application/vnd.mermaid' =>
    array (
      'a' =>
      array (
        0 => 'text/vnd.mermaid',
      ),
      'desc' =>
      array (
        0 => 'Mermaid diagram',
      ),
      'e' =>
      array (
        0 => 'mmd',
        1 => 'mermaid',
      ),
    ),
    'application/vnd.mfer' =>
    array (
      'e' =>
      array (
        0 => 'mwf',
      ),
    ),
    'application/vnd.mfmp' =>
    array (
      'e' =>
      array (
        0 => 'mfm',
      ),
    ),
    'application/vnd.micrografx.flo' =>
    array (
      'e' =>
      array (
        0 => 'flo',
      ),
    ),
    'application/vnd.micrografx.igx' =>
    array (
      'e' =>
      array (
        0 => 'igx',
      ),
    ),
    'application/vnd.microsoft.portable-executable' =>
    array (
      'desc' =>
      array (
        0 => 'Windows program',
      ),
      'e' =>
      array (
        0 => 'exe',
        1 => 'dll',
        2 => 'cpl',
        3 => 'drv',
        4 => 'scr',
        5 => 'ocx',
        6 => 'sys',
        7 => 'xll',
      ),
    ),
    'application/vnd.mif' =>
    array (
      'e' =>
      array (
        0 => 'mif',
      ),
    ),
    'application/vnd.mobius.daf' =>
    array (
      'e' =>
      array (
        0 => 'daf',
      ),
    ),
    'application/vnd.mobius.dis' =>
    array (
      'e' =>
      array (
        0 => 'dis',
      ),
    ),
    'application/vnd.mobius.mbk' =>
    array (
      'e' =>
      array (
        0 => 'mbk',
      ),
    ),
    'application/vnd.mobius.mqy' =>
    array (
      'e' =>
      array (
        0 => 'mqy',
      ),
    ),
    'application/vnd.mobius.msl' =>
    array (
      'e' =>
      array (
        0 => 'msl',
      ),
    ),
    'application/vnd.mobius.plc' =>
    array (
      'e' =>
      array (
        0 => 'plc',
      ),
    ),
    'application/vnd.mobius.txf' =>
    array (
      'e' =>
      array (
        0 => 'txf',
      ),
    ),
    'application/vnd.mophun.application' =>
    array (
      'e' =>
      array (
        0 => 'mpn',
      ),
    ),
    'application/vnd.mophun.certificate' =>
    array (
      'e' =>
      array (
        0 => 'mpc',
      ),
    ),
    'application/vnd.mozilla.xul+xml' =>
    array (
      'desc' =>
      array (
        0 => 'XUL interface document',
        1 => 'XUL: XML User interface markup Language',
      ),
      'e' =>
      array (
        0 => 'xul',
      ),
    ),
    'application/vnd.ms-access' =>
    array (
      'a' =>
      array (
        0 => 'application/msaccess',
        1 => 'application/vnd.msaccess',
        2 => 'application/x-msaccess',
        3 => 'application/mdb',
        4 => 'application/x-mdb',
        5 => 'zz-application/zz-winassoc-mdb',
      ),
      'desc' =>
      array (
        0 => 'JET database',
        1 => 'JET: Joint Engine Technology',
      ),
      'e' =>
      array (
        0 => 'mdb',
      ),
    ),
    'application/vnd.ms-artgalry' =>
    array (
      'e' =>
      array (
        0 => 'cil',
      ),
    ),
    'application/vnd.ms-asf' =>
    array (
      'a' =>
      array (
        0 => 'video/x-ms-wm',
        1 => 'video/x-ms-asf',
        2 => 'video/x-ms-asf-plugin',
      ),
      'desc' =>
      array (
        0 => 'ASF video',
        1 => 'ASF: Advanced Streaming Format',
      ),
      'e' =>
      array (
        0 => 'asf',
        1 => 'wm',
      ),
    ),
    'application/vnd.ms-cab-compressed' =>
    array (
      'a' =>
      array (
        0 => 'zz-application/zz-winassoc-cab',
      ),
      'desc' =>
      array (
        0 => 'Microsoft Cabinet archive',
      ),
      'e' =>
      array (
        0 => 'cab',
      ),
    ),
    'application/vnd.ms-excel' =>
    array (
      'a' =>
      array (
        0 => 'application/msexcel',
        1 => 'application/x-msexcel',
        2 => 'zz-application/zz-winassoc-xls',
      ),
      'desc' =>
      array (
        0 => 'Excel spreadsheet',
      ),
      'e' =>
      array (
        0 => 'xls',
        1 => 'xlm',
        2 => 'xla',
        3 => 'xlc',
        4 => 'xlt',
        5 => 'xlw',
        6 => 'xld',
      ),
    ),
    'application/vnd.ms-excel.addin.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'Excel add-in',
      ),
      'e' =>
      array (
        0 => 'xlam',
      ),
    ),
    'application/vnd.ms-excel.sheet.binary.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'Excel 2007 binary spreadsheet',
      ),
      'e' =>
      array (
        0 => 'xlsb',
      ),
    ),
    'application/vnd.ms-excel.sheet.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'Excel spreadsheet',
      ),
      'e' =>
      array (
        0 => 'xlsm',
      ),
    ),
    'application/vnd.ms-excel.template.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'Excel spreadsheet template',
      ),
      'e' =>
      array (
        0 => 'xltm',
      ),
    ),
    'application/vnd.ms-fontobject' =>
    array (
      'e' =>
      array (
        0 => 'eot',
      ),
    ),
    'application/vnd.ms-htmlhelp' =>
    array (
      'a' =>
      array (
        0 => 'application/x-chm',
      ),
      'desc' =>
      array (
        0 => 'CHM document',
        1 => 'CHM: Compiled Help Modules',
      ),
      'e' =>
      array (
        0 => 'chm',
      ),
    ),
    'application/vnd.ms-ims' =>
    array (
      'e' =>
      array (
        0 => 'ims',
      ),
    ),
    'application/vnd.ms-lrm' =>
    array (
      'e' =>
      array (
        0 => 'lrm',
      ),
    ),
    'application/vnd.ms-officetheme' =>
    array (
      'desc' =>
      array (
        0 => 'Microsoft Office 2007 theme',
      ),
      'e' =>
      array (
        0 => 'thmx',
      ),
    ),
    'application/vnd.ms-outlook' =>
    array (
      'desc' =>
      array (
        0 => 'Microsoft Outlook item',
      ),
      'e' =>
      array (
        0 => 'oft',
        1 => 'msg',
      ),
    ),
    'application/vnd.ms-pki.seccat' =>
    array (
      'desc' =>
      array (
        0 => 'Windows security catalog',
      ),
      'e' =>
      array (
        0 => 'cat',
      ),
    ),
    'application/vnd.ms-pki.stl' =>
    array (
      'e' =>
      array (
        0 => 'stl',
      ),
    ),
    'application/vnd.ms-powerpoint' =>
    array (
      'a' =>
      array (
        0 => 'application/powerpoint',
        1 => 'application/mspowerpoint',
        2 => 'application/x-mspowerpoint',
      ),
      'desc' =>
      array (
        0 => 'PowerPoint presentation',
      ),
      'e' =>
      array (
        0 => 'ppt',
        1 => 'pps',
        2 => 'pot',
        3 => 'ppz',
      ),
    ),
    'application/vnd.ms-powerpoint.addin.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint add-in',
      ),
      'e' =>
      array (
        0 => 'ppam',
      ),
    ),
    'application/vnd.ms-powerpoint.presentation.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint presentation',
      ),
      'e' =>
      array (
        0 => 'pptm',
      ),
    ),
    'application/vnd.ms-powerpoint.slide.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint slide',
      ),
      'e' =>
      array (
        0 => 'sldm',
      ),
    ),
    'application/vnd.ms-powerpoint.slideshow.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint presentation',
      ),
      'e' =>
      array (
        0 => 'ppsm',
      ),
    ),
    'application/vnd.ms-powerpoint.template.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint presentation template',
      ),
      'e' =>
      array (
        0 => 'potm',
      ),
    ),
    'application/vnd.ms-project' =>
    array (
      'e' =>
      array (
        0 => 'mpp',
        1 => 'mpt',
      ),
    ),
    'application/vnd.ms-publisher' =>
    array (
      'desc' =>
      array (
        0 => 'Microsoft Publisher document',
      ),
      'e' =>
      array (
        0 => 'pub',
      ),
    ),
    'application/vnd.ms-tnef' =>
    array (
      'a' =>
      array (
        0 => 'application/ms-tnef',
      ),
      'desc' =>
      array (
        0 => 'TNEF message',
        1 => 'TNEF: Transport Neutral Encapsulation Format',
      ),
      'e' =>
      array (
        0 => 'tnef',
        1 => 'tnf',
      ),
    ),
    'application/vnd.ms-visio.drawing.macroenabled.main+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Office Open XML Visio drawing',
      ),
      'e' =>
      array (
        0 => 'vsdm',
      ),
    ),
    'application/vnd.ms-visio.drawing.main+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Office Open XML Visio drawing',
      ),
      'e' =>
      array (
        0 => 'vsdx',
      ),
    ),
    'application/vnd.ms-visio.stencil.macroenabled.main+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Office Open XML Visio stencil',
      ),
      'e' =>
      array (
        0 => 'vssm',
      ),
    ),
    'application/vnd.ms-visio.stencil.main+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Office Open XML Visio stencil',
      ),
      'e' =>
      array (
        0 => 'vssx',
      ),
    ),
    'application/vnd.ms-visio.template.macroenabled.main+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Office Open XML Visio template',
      ),
      'e' =>
      array (
        0 => 'vstm',
      ),
    ),
    'application/vnd.ms-visio.template.main+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Office Open XML Visio template',
      ),
      'e' =>
      array (
        0 => 'vstx',
      ),
    ),
    'application/vnd.ms-word.document.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'Word document',
      ),
      'e' =>
      array (
        0 => 'docm',
      ),
    ),
    'application/vnd.ms-word.template.macroenabled.12' =>
    array (
      'desc' =>
      array (
        0 => 'Word document template',
      ),
      'e' =>
      array (
        0 => 'dotm',
      ),
    ),
    'application/vnd.ms-works' =>
    array (
      'desc' =>
      array (
        0 => 'Microsoft Works document',
      ),
      'e' =>
      array (
        0 => 'wps',
        1 => 'wks',
        2 => 'wcm',
        3 => 'wdb',
        4 => 'xlr',
      ),
    ),
    'application/vnd.ms-wpl' =>
    array (
      'desc' =>
      array (
        0 => 'WPL playlist',
        1 => 'WPL: Windows Media Player Playlist',
      ),
      'e' =>
      array (
        0 => 'wpl',
      ),
    ),
    'application/vnd.ms-xpsdocument' =>
    array (
      'a' =>
      array (
        0 => 'application/xps',
      ),
      'desc' =>
      array (
        0 => 'XPS document',
        1 => 'XPS: XML Paper Specification',
      ),
      'e' =>
      array (
        0 => 'xps',
      ),
    ),
    'application/vnd.mseq' =>
    array (
      'e' =>
      array (
        0 => 'mseq',
      ),
    ),
    'application/vnd.musician' =>
    array (
      'e' =>
      array (
        0 => 'mus',
      ),
    ),
    'application/vnd.muvee.style' =>
    array (
      'e' =>
      array (
        0 => 'msty',
      ),
    ),
    'application/vnd.mynfc' =>
    array (
      'e' =>
      array (
        0 => 'taglet',
      ),
    ),
    'application/vnd.neurolanguage.nlu' =>
    array (
      'e' =>
      array (
        0 => 'nlu',
      ),
    ),
    'application/vnd.nintendo.nitro.rom' =>
    array (
      'a' =>
      array (
        0 => 'application/x-nintendo-ds-rom',
      ),
      'desc' =>
      array (
        0 => 'Nintendo DS ROM',
        1 => 'DS: Dual Screen/Developers\' System',
      ),
      'e' =>
      array (
        0 => 'nds',
      ),
    ),
    'application/vnd.nintendo.snes.rom' =>
    array (
      'a' =>
      array (
        0 => 'application/x-snes-rom',
      ),
      'desc' =>
      array (
        0 => 'Super NES ROM',
      ),
      'e' =>
      array (
        0 => 'sfc',
        1 => 'smc',
      ),
    ),
    'application/vnd.nitf' =>
    array (
      'a' =>
      array (
        0 => 'image/nitf',
        1 => 'image/ntf',
      ),
      'desc' =>
      array (
        0 => 'NITF image',
        1 => 'NITF: National Imagery Transmission Format',
      ),
      'e' =>
      array (
        0 => 'ntf',
        1 => 'nitf',
      ),
    ),
    'application/vnd.noblenet-directory' =>
    array (
      'e' =>
      array (
        0 => 'nnd',
      ),
    ),
    'application/vnd.noblenet-sealer' =>
    array (
      'e' =>
      array (
        0 => 'nns',
      ),
    ),
    'application/vnd.noblenet-web' =>
    array (
      'e' =>
      array (
        0 => 'nnw',
      ),
    ),
    'application/vnd.nokia.n-gage.data' =>
    array (
      'e' =>
      array (
        0 => 'ngdat',
      ),
    ),
    'application/vnd.nokia.n-gage.symbian.install' =>
    array (
      'e' =>
      array (
        0 => 'n-gage',
      ),
    ),
    'application/vnd.nokia.radio-preset' =>
    array (
      'e' =>
      array (
        0 => 'rpst',
      ),
    ),
    'application/vnd.nokia.radio-presets' =>
    array (
      'e' =>
      array (
        0 => 'rpss',
      ),
    ),
    'application/vnd.novadigm.edm' =>
    array (
      'e' =>
      array (
        0 => 'edm',
      ),
    ),
    'application/vnd.novadigm.edx' =>
    array (
      'e' =>
      array (
        0 => 'edx',
      ),
    ),
    'application/vnd.novadigm.ext' =>
    array (
      'e' =>
      array (
        0 => 'ext',
      ),
    ),
    'application/vnd.oasis.opendocument.base' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.oasis.opendocument.database',
        1 => 'application/vnd.sun.xml.base',
      ),
      'desc' =>
      array (
        0 => 'ODB database',
        1 => 'ODB: OpenDocument Database',
      ),
      'e' =>
      array (
        0 => 'odb',
      ),
    ),
    'application/vnd.oasis.opendocument.chart' =>
    array (
      'desc' =>
      array (
        0 => 'ODC chart',
        1 => 'ODC: OpenDocument Chart',
      ),
      'e' =>
      array (
        0 => 'odc',
      ),
    ),
    'application/vnd.oasis.opendocument.chart-template' =>
    array (
      'desc' =>
      array (
        0 => 'ODC template',
        1 => 'ODC: OpenDocument Chart',
      ),
      'e' =>
      array (
        0 => 'otc',
      ),
    ),
    'application/vnd.oasis.opendocument.formula' =>
    array (
      'desc' =>
      array (
        0 => 'ODF formula',
        1 => 'ODF: OpenDocument Formula',
      ),
      'e' =>
      array (
        0 => 'odf',
      ),
    ),
    'application/vnd.oasis.opendocument.formula-template' =>
    array (
      'desc' =>
      array (
        0 => 'ODF template',
        1 => 'ODF: OpenDocument Formula',
      ),
      'e' =>
      array (
        0 => 'odft',
        1 => 'otf',
      ),
    ),
    'application/vnd.oasis.opendocument.graphics' =>
    array (
      'desc' =>
      array (
        0 => 'ODG drawing',
        1 => 'ODG: OpenDocument Drawing',
      ),
      'e' =>
      array (
        0 => 'odg',
      ),
    ),
    'application/vnd.oasis.opendocument.graphics-flat-xml' =>
    array (
      'desc' =>
      array (
        0 => 'ODG drawing (Flat XML)',
        1 => 'FODG: OpenDocument Drawing (Flat XML)',
      ),
      'e' =>
      array (
        0 => 'fodg',
      ),
    ),
    'application/vnd.oasis.opendocument.graphics-template' =>
    array (
      'desc' =>
      array (
        0 => 'ODG template',
        1 => 'ODG: OpenDocument Drawing',
      ),
      'e' =>
      array (
        0 => 'otg',
      ),
    ),
    'application/vnd.oasis.opendocument.image' =>
    array (
      'desc' =>
      array (
        0 => 'ODI image',
        1 => 'ODI: OpenDocument Image',
      ),
      'e' =>
      array (
        0 => 'odi',
      ),
    ),
    'application/vnd.oasis.opendocument.image-template' =>
    array (
      'e' =>
      array (
        0 => 'oti',
      ),
    ),
    'application/vnd.oasis.opendocument.presentation' =>
    array (
      'desc' =>
      array (
        0 => 'ODP presentation',
        1 => 'ODP: OpenDocument Presentation',
      ),
      'e' =>
      array (
        0 => 'odp',
      ),
    ),
    'application/vnd.oasis.opendocument.presentation-flat-xml' =>
    array (
      'desc' =>
      array (
        0 => 'ODP presentation (Flat XML)',
        1 => 'FODP: OpenDocument Presentation (Flat XML)',
      ),
      'e' =>
      array (
        0 => 'fodp',
      ),
    ),
    'application/vnd.oasis.opendocument.presentation-template' =>
    array (
      'desc' =>
      array (
        0 => 'ODP template',
        1 => 'ODP: OpenDocument Presentation',
      ),
      'e' =>
      array (
        0 => 'otp',
      ),
    ),
    'application/vnd.oasis.opendocument.spreadsheet' =>
    array (
      'desc' =>
      array (
        0 => 'ODS spreadsheet',
        1 => 'ODS: OpenDocument Spreadsheet',
      ),
      'e' =>
      array (
        0 => 'ods',
      ),
    ),
    'application/vnd.oasis.opendocument.spreadsheet-flat-xml' =>
    array (
      'desc' =>
      array (
        0 => 'ODS spreadsheet (Flat XML)',
        1 => 'FODS: OpenDocument Spreadsheet (Flat XML)',
      ),
      'e' =>
      array (
        0 => 'fods',
      ),
    ),
    'application/vnd.oasis.opendocument.spreadsheet-template' =>
    array (
      'desc' =>
      array (
        0 => 'ODS template',
        1 => 'ODS: OpenDocument Spreadsheet',
      ),
      'e' =>
      array (
        0 => 'ots',
      ),
    ),
    'application/vnd.oasis.opendocument.text' =>
    array (
      'desc' =>
      array (
        0 => 'ODT document',
        1 => 'ODT: OpenDocument Text',
      ),
      'e' =>
      array (
        0 => 'odt',
      ),
    ),
    'application/vnd.oasis.opendocument.text-flat-xml' =>
    array (
      'desc' =>
      array (
        0 => 'ODT document (Flat XML)',
        1 => 'FODT: OpenDocument Text (Flat XML)',
      ),
      'e' =>
      array (
        0 => 'fodt',
      ),
    ),
    'application/vnd.oasis.opendocument.text-master' =>
    array (
      'desc' =>
      array (
        0 => 'ODM document',
        1 => 'ODM: OpenDocument Master',
      ),
      'e' =>
      array (
        0 => 'odm',
      ),
    ),
    'application/vnd.oasis.opendocument.text-master-template' =>
    array (
      'desc' =>
      array (
        0 => 'ODM template',
        1 => 'ODM: OpenDocument Master',
      ),
      'e' =>
      array (
        0 => 'otm',
      ),
    ),
    'application/vnd.oasis.opendocument.text-template' =>
    array (
      'desc' =>
      array (
        0 => 'ODT template',
        1 => 'ODT: OpenDocument Text',
      ),
      'e' =>
      array (
        0 => 'ott',
      ),
    ),
    'application/vnd.oasis.opendocument.text-web' =>
    array (
      'desc' =>
      array (
        0 => 'OTH template',
        1 => 'OTH: OpenDocument HTML',
      ),
      'e' =>
      array (
        0 => 'oth',
      ),
    ),
    'application/vnd.olpc-sugar' =>
    array (
      'e' =>
      array (
        0 => 'xo',
      ),
    ),
    'application/vnd.oma.dd2+xml' =>
    array (
      'e' =>
      array (
        0 => 'dd2',
      ),
    ),
    'application/vnd.openofficeorg.extension' =>
    array (
      'desc' =>
      array (
        0 => 'LibreOffice extension',
      ),
      'e' =>
      array (
        0 => 'oxt',
      ),
    ),
    'application/vnd.openstreetmap.data+xml' =>
    array (
      'a' =>
      array (
        0 => 'application/x-osm+xml',
      ),
      'desc' =>
      array (
        0 => 'OpenStreetMap geographic data',
        1 => 'OSM: OpenStreetMap',
      ),
      'e' =>
      array (
        0 => 'osm',
        1 => 'osm.xml',
        2 => 'osh',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.presentationml.presentation' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint 2007 presentation',
      ),
      'e' =>
      array (
        0 => 'pptx',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.presentationml.slide' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint 2007 slide',
      ),
      'e' =>
      array (
        0 => 'sldx',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.presentationml.slideshow' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint 2007 show',
      ),
      'e' =>
      array (
        0 => 'ppsx',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.presentationml.template' =>
    array (
      'desc' =>
      array (
        0 => 'PowerPoint 2007 presentation template',
      ),
      'e' =>
      array (
        0 => 'potx',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' =>
    array (
      'desc' =>
      array (
        0 => 'Excel 2007 spreadsheet',
      ),
      'e' =>
      array (
        0 => 'xlsx',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.spreadsheetml.template' =>
    array (
      'desc' =>
      array (
        0 => 'Excel 2007 spreadsheet template',
      ),
      'e' =>
      array (
        0 => 'xltx',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' =>
    array (
      'desc' =>
      array (
        0 => 'Word 2007 document',
      ),
      'e' =>
      array (
        0 => 'docx',
      ),
    ),
    'application/vnd.openxmlformats-officedocument.wordprocessingml.template' =>
    array (
      'desc' =>
      array (
        0 => 'Word 2007 document template',
      ),
      'e' =>
      array (
        0 => 'dotx',
      ),
    ),
    'application/vnd.osgeo.mapguide.package' =>
    array (
      'e' =>
      array (
        0 => 'mgp',
      ),
    ),
    'application/vnd.osgi.dp' =>
    array (
      'e' =>
      array (
        0 => 'dp',
      ),
    ),
    'application/vnd.osgi.subsystem' =>
    array (
      'e' =>
      array (
        0 => 'esa',
      ),
    ),
    'application/vnd.palm' =>
    array (
      'a' =>
      array (
        0 => 'application/x-palm-database',
      ),
      'desc' =>
      array (
        0 => 'Palm OS database',
      ),
      'e' =>
      array (
        0 => 'pdb',
        1 => 'pqa',
        2 => 'oprc',
        3 => 'prc',
      ),
    ),
    'application/vnd.pawaafile' =>
    array (
      'e' =>
      array (
        0 => 'paw',
      ),
    ),
    'application/vnd.pg.format' =>
    array (
      'e' =>
      array (
        0 => 'str',
      ),
    ),
    'application/vnd.pg.osasli' =>
    array (
      'e' =>
      array (
        0 => 'ei6',
      ),
    ),
    'application/vnd.picsel' =>
    array (
      'e' =>
      array (
        0 => 'efif',
      ),
    ),
    'application/vnd.pmi.widget' =>
    array (
      'e' =>
      array (
        0 => 'wg',
      ),
    ),
    'application/vnd.pmtiles' =>
    array (
      'desc' =>
      array (
        0 => 'PMTiles tileset',
      ),
      'e' =>
      array (
        0 => 'pmtiles',
      ),
    ),
    'application/vnd.pocketlearn' =>
    array (
      'e' =>
      array (
        0 => 'plf',
      ),
    ),
    'application/vnd.powerbuilder6' =>
    array (
      'e' =>
      array (
        0 => 'pbd',
      ),
    ),
    'application/vnd.previewsystems.box' =>
    array (
      'e' =>
      array (
        0 => 'box',
      ),
    ),
    'application/vnd.proteus.magazine' =>
    array (
      'e' =>
      array (
        0 => 'mgz',
      ),
    ),
    'application/vnd.publishare-delta-tree' =>
    array (
      'e' =>
      array (
        0 => 'qps',
      ),
    ),
    'application/vnd.pvi.ptid1' =>
    array (
      'e' =>
      array (
        0 => 'ptid',
      ),
    ),
    'application/vnd.quark.quarkxpress' =>
    array (
      'desc' =>
      array (
        0 => 'QuarkXPress document',
      ),
      'e' =>
      array (
        0 => 'qxd',
        1 => 'qxt',
        2 => 'qwd',
        3 => 'qwt',
        4 => 'qxl',
        5 => 'qxb',
        6 => 'qxp',
      ),
    ),
    'application/vnd.rar' =>
    array (
      'a' =>
      array (
        0 => 'application/x-rar',
        1 => 'application/x-rar-compressed',
      ),
      'desc' =>
      array (
        0 => 'RAR archive',
        1 => 'RAR: Roshal ARchive',
      ),
      'e' =>
      array (
        0 => 'rar',
      ),
    ),
    'application/vnd.realvnc.bed' =>
    array (
      'e' =>
      array (
        0 => 'bed',
      ),
    ),
    'application/vnd.recordare.musicxml' =>
    array (
      'e' =>
      array (
        0 => 'mxl',
      ),
    ),
    'application/vnd.recordare.musicxml+xml' =>
    array (
      'e' =>
      array (
        0 => 'musicxml',
      ),
    ),
    'application/vnd.rig.cryptonote' =>
    array (
      'e' =>
      array (
        0 => 'cryptonote',
      ),
    ),
    'application/vnd.rim.cod' =>
    array (
      'e' =>
      array (
        0 => 'cod',
      ),
    ),
    'application/vnd.rn-realmedia' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.rn-realmedia-vbr',
      ),
      'desc' =>
      array (
        0 => 'RealMedia document',
      ),
      'e' =>
      array (
        0 => 'rm',
        1 => 'rmj',
        2 => 'rmm',
        3 => 'rms',
        4 => 'rmx',
        5 => 'rmvb',
      ),
    ),
    'application/vnd.route66.link66+xml' =>
    array (
      'e' =>
      array (
        0 => 'link66',
      ),
    ),
    'application/vnd.sailingtracker.track' =>
    array (
      'e' =>
      array (
        0 => 'st',
      ),
    ),
    'application/vnd.seemail' =>
    array (
      'e' =>
      array (
        0 => 'see',
      ),
    ),
    'application/vnd.sema' =>
    array (
      'e' =>
      array (
        0 => 'sema',
      ),
    ),
    'application/vnd.semd' =>
    array (
      'e' =>
      array (
        0 => 'semd',
      ),
    ),
    'application/vnd.semf' =>
    array (
      'e' =>
      array (
        0 => 'semf',
      ),
    ),
    'application/vnd.shana.informed.formdata' =>
    array (
      'e' =>
      array (
        0 => 'ifm',
      ),
    ),
    'application/vnd.shana.informed.formtemplate' =>
    array (
      'e' =>
      array (
        0 => 'itp',
      ),
    ),
    'application/vnd.shana.informed.interchange' =>
    array (
      'e' =>
      array (
        0 => 'iif',
      ),
    ),
    'application/vnd.shana.informed.package' =>
    array (
      'e' =>
      array (
        0 => 'ipk',
      ),
    ),
    'application/vnd.shp' =>
    array (
      'a' =>
      array (
        0 => 'application/x-shapefile',
        1 => 'application/x-esri-shape',
      ),
      'desc' =>
      array (
        0 => 'ESRI Shapefile geometry',
      ),
      'e' =>
      array (
        0 => 'shp',
      ),
    ),
    'application/vnd.shx' =>
    array (
      'a' =>
      array (
        0 => 'application/x-esri-shape-index',
      ),
      'desc' =>
      array (
        0 => 'ESRI Shapefile index',
      ),
      'e' =>
      array (
        0 => 'shx',
      ),
    ),
    'application/vnd.simtech-mindmapper' =>
    array (
      'e' =>
      array (
        0 => 'twd',
        1 => 'twds',
      ),
    ),
    'application/vnd.smaf' =>
    array (
      'a' =>
      array (
        0 => 'application/x-smaf',
      ),
      'desc' =>
      array (
        0 => 'SMAF audio',
        1 => 'SMAF: Synthetic music Mobile Application Format',
      ),
      'e' =>
      array (
        0 => 'mmf',
        1 => 'smaf',
      ),
    ),
    'application/vnd.smart.teacher' =>
    array (
      'e' =>
      array (
        0 => 'teacher',
      ),
    ),
    'application/vnd.snap' =>
    array (
      'desc' =>
      array (
        0 => 'Snap package',
      ),
      'e' =>
      array (
        0 => 'snap',
      ),
    ),
    'application/vnd.softpres-ipf-disk-image' =>
    array (
      'desc' =>
      array (
        0 => 'IPF floppy disk image',
        1 => 'IPF: Interchangeable Preservation Format',
      ),
      'e' =>
      array (
        0 => 'ipf',
      ),
    ),
    'application/vnd.solent.sdkm+xml' =>
    array (
      'e' =>
      array (
        0 => 'sdkm',
        1 => 'sdkd',
      ),
    ),
    'application/vnd.spotfire.dxp' =>
    array (
      'e' =>
      array (
        0 => 'dxp',
      ),
    ),
    'application/vnd.spotfire.sfs' =>
    array (
      'e' =>
      array (
        0 => 'sfs',
      ),
    ),
    'application/vnd.sqlite3' =>
    array (
      'a' =>
      array (
        0 => 'application/x-sqlite3',
      ),
      'desc' =>
      array (
        0 => 'SQLite3 database',
      ),
      'e' =>
      array (
        0 => 'sqlite',
        1 => 'sqlite3',
      ),
    ),
    'application/vnd.squashfs' =>
    array (
      'desc' =>
      array (
        0 => 'Squashfs filesystem image',
      ),
      'e' =>
      array (
        0 => 'sfs',
        1 => 'sqfs',
        2 => 'sqsh',
        3 => 'squashfs',
      ),
    ),
    'application/vnd.stardivision.calc' =>
    array (
      'desc' =>
      array (
        0 => 'StarCalc 5 spreadsheet',
      ),
      'e' =>
      array (
        0 => 'sdc',
      ),
    ),
    'application/vnd.stardivision.chart' =>
    array (
      'desc' =>
      array (
        0 => 'StarChart 5 chart',
      ),
      'e' =>
      array (
        0 => 'sds',
      ),
    ),
    'application/vnd.stardivision.draw' =>
    array (
      'desc' =>
      array (
        0 => 'StarDraw 5 drawing',
      ),
      'e' =>
      array (
        0 => 'sda',
      ),
    ),
    'application/vnd.stardivision.impress' =>
    array (
      'desc' =>
      array (
        0 => 'StarImpress 5 presentation',
      ),
      'e' =>
      array (
        0 => 'sdd',
      ),
    ),
    'application/vnd.stardivision.impress-packed' =>
    array (
      'desc' =>
      array (
        0 => 'StarImpress packed presentation',
      ),
      'e' =>
      array (
        0 => 'sdp',
      ),
    ),
    'application/vnd.stardivision.mail' =>
    array (
      'desc' =>
      array (
        0 => 'StarMail 5 email',
      ),
      'e' =>
      array (
        0 => 'sdm',
      ),
    ),
    'application/vnd.stardivision.math' =>
    array (
      'desc' =>
      array (
        0 => 'StarMath 5 formula',
      ),
      'e' =>
      array (
        0 => 'smf',
      ),
    ),
    'application/vnd.stardivision.writer' =>
    array (
      'desc' =>
      array (
        0 => 'StarWriter 5 document',
      ),
      'e' =>
      array (
        0 => 'sdw',
        1 => 'vor',
      ),
    ),
    'application/vnd.stardivision.writer-global' =>
    array (
      'desc' =>
      array (
        0 => 'StarWriter 5 master document',
      ),
      'e' =>
      array (
        0 => 'sgl',
      ),
    ),
    'application/vnd.stepmania.package' =>
    array (
      'e' =>
      array (
        0 => 'smzip',
      ),
    ),
    'application/vnd.stepmania.stepchart' =>
    array (
      'e' =>
      array (
        0 => 'sm',
      ),
    ),
    'application/vnd.sun.xml.calc' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Calc spreadsheet',
      ),
      'e' =>
      array (
        0 => 'sxc',
      ),
    ),
    'application/vnd.sun.xml.calc.template' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Calc template',
      ),
      'e' =>
      array (
        0 => 'stc',
      ),
    ),
    'application/vnd.sun.xml.draw' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Draw drawing',
      ),
      'e' =>
      array (
        0 => 'sxd',
      ),
    ),
    'application/vnd.sun.xml.draw.template' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Draw template',
      ),
      'e' =>
      array (
        0 => 'std',
      ),
    ),
    'application/vnd.sun.xml.impress' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Impress presentation',
      ),
      'e' =>
      array (
        0 => 'sxi',
      ),
    ),
    'application/vnd.sun.xml.impress.template' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Impress template',
      ),
      'e' =>
      array (
        0 => 'sti',
      ),
    ),
    'application/vnd.sun.xml.math' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Math formula',
      ),
      'e' =>
      array (
        0 => 'sxm',
      ),
    ),
    'application/vnd.sun.xml.writer' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Writer document',
      ),
      'e' =>
      array (
        0 => 'sxw',
      ),
    ),
    'application/vnd.sun.xml.writer.global' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Writer global document',
      ),
      'e' =>
      array (
        0 => 'sxg',
      ),
    ),
    'application/vnd.sun.xml.writer.template' =>
    array (
      'desc' =>
      array (
        0 => 'OpenOffice.org 1.0 Writer template',
      ),
      'e' =>
      array (
        0 => 'stw',
      ),
    ),
    'application/vnd.sus-calendar' =>
    array (
      'e' =>
      array (
        0 => 'sus',
        1 => 'susp',
      ),
    ),
    'application/vnd.svd' =>
    array (
      'e' =>
      array (
        0 => 'svd',
      ),
    ),
    'application/vnd.symbian.install' =>
    array (
      'desc' =>
      array (
        0 => 'SIS package',
        1 => 'SIS: Symbian Installation File',
      ),
      'e' =>
      array (
        0 => 'sis',
        1 => 'sisx',
      ),
    ),
    'application/vnd.syncml+xml' =>
    array (
      'e' =>
      array (
        0 => 'xsm',
      ),
    ),
    'application/vnd.syncml.dm+wbxml' =>
    array (
      'e' =>
      array (
        0 => 'bdm',
      ),
    ),
    'application/vnd.syncml.dm+xml' =>
    array (
      'e' =>
      array (
        0 => 'xdm',
      ),
    ),
    'application/vnd.tao.intent-module-archive' =>
    array (
      'e' =>
      array (
        0 => 'tao',
      ),
    ),
    'application/vnd.tcpdump.pcap' =>
    array (
      'a' =>
      array (
        0 => 'application/x-pcap',
        1 => 'application/pcap',
      ),
      'desc' =>
      array (
        0 => 'Network packet capture',
      ),
      'e' =>
      array (
        0 => 'pcap',
        1 => 'cap',
        2 => 'dmp',
      ),
    ),
    'application/vnd.tmobile-livetv' =>
    array (
      'e' =>
      array (
        0 => 'tmo',
      ),
    ),
    'application/vnd.trid.tpt' =>
    array (
      'e' =>
      array (
        0 => 'tpt',
      ),
    ),
    'application/vnd.triscape.mxs' =>
    array (
      'e' =>
      array (
        0 => 'mxs',
      ),
    ),
    'application/vnd.trueapp' =>
    array (
      'e' =>
      array (
        0 => 'tra',
      ),
    ),
    'application/vnd.ufdl' =>
    array (
      'e' =>
      array (
        0 => 'ufd',
        1 => 'ufdl',
      ),
    ),
    'application/vnd.uiq.theme' =>
    array (
      'e' =>
      array (
        0 => 'utz',
      ),
    ),
    'application/vnd.umajin' =>
    array (
      'e' =>
      array (
        0 => 'umj',
      ),
    ),
    'application/vnd.unity' =>
    array (
      'e' =>
      array (
        0 => 'unityweb',
      ),
    ),
    'application/vnd.uoml+xml' =>
    array (
      'e' =>
      array (
        0 => 'uoml',
      ),
    ),
    'application/vnd.vcx' =>
    array (
      'e' =>
      array (
        0 => 'vcx',
      ),
    ),
    'application/vnd.visio' =>
    array (
      'desc' =>
      array (
        0 => 'Microsoft Visio document',
      ),
      'e' =>
      array (
        0 => 'vsd',
        1 => 'vst',
        2 => 'vss',
        3 => 'vsw',
      ),
    ),
    'application/vnd.visionary' =>
    array (
      'e' =>
      array (
        0 => 'vis',
      ),
    ),
    'application/vnd.vsf' =>
    array (
      'e' =>
      array (
        0 => 'vsf',
      ),
    ),
    'application/vnd.wap.wbxml' =>
    array (
      'e' =>
      array (
        0 => 'wbxml',
      ),
    ),
    'application/vnd.wap.wmlc' =>
    array (
      'e' =>
      array (
        0 => 'wmlc',
      ),
    ),
    'application/vnd.wap.wmlscriptc' =>
    array (
      'e' =>
      array (
        0 => 'wmlsc',
      ),
    ),
    'application/vnd.webturbo' =>
    array (
      'e' =>
      array (
        0 => 'wtb',
      ),
    ),
    'application/vnd.wolfram.player' =>
    array (
      'e' =>
      array (
        0 => 'nbp',
      ),
    ),
    'application/vnd.wordperfect' =>
    array (
      'a' =>
      array (
        0 => 'application/x-wordperfect',
        1 => 'application/wordperfect',
      ),
      'desc' =>
      array (
        0 => 'WordPerfect document',
      ),
      'e' =>
      array (
        0 => 'wpd',
        1 => 'wp',
        2 => 'wp4',
        3 => 'wp5',
        4 => 'wp6',
        5 => 'wpp',
      ),
    ),
    'application/vnd.wqd' =>
    array (
      'e' =>
      array (
        0 => 'wqd',
      ),
    ),
    'application/vnd.wt.stf' =>
    array (
      'e' =>
      array (
        0 => 'stf',
      ),
    ),
    'application/vnd.xara' =>
    array (
      'e' =>
      array (
        0 => 'xar',
      ),
    ),
    'application/vnd.xfdl' =>
    array (
      'e' =>
      array (
        0 => 'xfdl',
      ),
    ),
    'application/vnd.yamaha.hv-dic' =>
    array (
      'e' =>
      array (
        0 => 'hvd',
      ),
    ),
    'application/vnd.yamaha.hv-script' =>
    array (
      'e' =>
      array (
        0 => 'hvs',
      ),
    ),
    'application/vnd.yamaha.hv-voice' =>
    array (
      'e' =>
      array (
        0 => 'hvp',
      ),
    ),
    'application/vnd.yamaha.openscoreformat' =>
    array (
      'e' =>
      array (
        0 => 'osf',
      ),
    ),
    'application/vnd.yamaha.openscoreformat.osfpvg+xml' =>
    array (
      'e' =>
      array (
        0 => 'osfpvg',
      ),
    ),
    'application/vnd.yamaha.smaf-audio' =>
    array (
      'e' =>
      array (
        0 => 'saf',
      ),
    ),
    'application/vnd.yamaha.smaf-phrase' =>
    array (
      'e' =>
      array (
        0 => 'spf',
      ),
    ),
    'application/vnd.yellowriver-custom-menu' =>
    array (
      'e' =>
      array (
        0 => 'cmp',
      ),
    ),
    'application/vnd.zul' =>
    array (
      'e' =>
      array (
        0 => 'zir',
        1 => 'zirz',
      ),
    ),
    'application/vnd.zzazz.deck+xml' =>
    array (
      'e' =>
      array (
        0 => 'zaz',
      ),
    ),
    'application/voicexml+xml' =>
    array (
      'e' =>
      array (
        0 => 'vxml',
      ),
    ),
    'application/wasm' =>
    array (
      'desc' =>
      array (
        0 => 'WASM binary module',
        1 => 'WASM: Web Assembly',
      ),
      'e' =>
      array (
        0 => 'wasm',
      ),
    ),
    'application/widget' =>
    array (
      'e' =>
      array (
        0 => 'wgt',
      ),
    ),
    'application/winhlp' =>
    array (
      'a' =>
      array (
        0 => 'zz-application/zz-winassoc-hlp',
      ),
      'desc' =>
      array (
        0 => 'WinHelp help file',
      ),
      'e' =>
      array (
        0 => 'hlp',
      ),
    ),
    'application/wsdl+xml' =>
    array (
      'e' =>
      array (
        0 => 'wsdl',
      ),
    ),
    'application/wspolicy+xml' =>
    array (
      'e' =>
      array (
        0 => 'wspolicy',
      ),
    ),
    'application/x-7z-compressed' =>
    array (
      'desc' =>
      array (
        0 => '7-zip archive',
      ),
      'e' =>
      array (
        0 => '7z',
        1 => '7z.001',
      ),
    ),
    'application/x-abiword' =>
    array (
      'desc' =>
      array (
        0 => 'AbiWord document',
      ),
      'e' =>
      array (
        0 => 'abw',
        1 => 'abw.crashed',
        2 => 'abw.gz',
        3 => 'zabw',
      ),
    ),
    'application/x-ace' =>
    array (
      'desc' =>
      array (
        0 => 'ACE archive',
      ),
      'e' =>
      array (
        0 => 'ace',
      ),
    ),
    'application/x-ace-compressed' =>
    array (
      'e' =>
      array (
        0 => 'ace',
      ),
    ),
    'application/x-alcohol-120-cd-image' =>
    array (
      'desc' =>
      array (
        0 => 'Alcohol 120% disc image',
      ),
      'e' =>
      array (
        0 => 'mdf',
      ),
    ),
    'application/x-alpine-package-keeper-package' =>
    array (
      'desc' =>
      array (
        0 => 'Alpine Package Keeper package',
      ),
      'e' =>
      array (
        0 => 'apk',
      ),
    ),
    'application/x-alz' =>
    array (
      'desc' =>
      array (
        0 => 'Alzip archive',
      ),
      'e' =>
      array (
        0 => 'alz',
      ),
    ),
    'application/x-amf' =>
    array (
      'desc' =>
      array (
        0 => 'AMF 3D model',
        1 => 'AMF: Additive Manufacturing File',
      ),
      'e' =>
      array (
        0 => 'amf',
      ),
    ),
    'application/x-amiga-disk-format' =>
    array (
      'desc' =>
      array (
        0 => 'Amiga disk image',
      ),
      'e' =>
      array (
        0 => 'adf',
      ),
    ),
    'application/x-amipro' =>
    array (
      'desc' =>
      array (
        0 => 'Lotus AmiPro document',
      ),
      'e' =>
      array (
        0 => 'sam',
      ),
    ),
    'application/x-aportisdoc' =>
    array (
      'desc' =>
      array (
        0 => 'AportisDoc document',
      ),
      'e' =>
      array (
        0 => 'pdb',
        1 => 'pdc',
      ),
    ),
    'application/x-apple-diskimage' =>
    array (
      'desc' =>
      array (
        0 => 'Apple disk image',
      ),
      'e' =>
      array (
        0 => 'dmg',
      ),
    ),
    'application/x-apple-systemprofiler+xml' =>
    array (
      'desc' =>
      array (
        0 => 'Apple System Profiler',
      ),
      'e' =>
      array (
        0 => 'spx',
      ),
    ),
    'application/x-appleworks-document' =>
    array (
      'desc' =>
      array (
        0 => 'AppleWorks document',
      ),
      'e' =>
      array (
        0 => 'cwk',
      ),
    ),
    'application/x-applix-spreadsheet' =>
    array (
      'desc' =>
      array (
        0 => 'Applix Spreadsheets spreadsheet',
      ),
      'e' =>
      array (
        0 => 'as',
      ),
    ),
    'application/x-applix-word' =>
    array (
      'desc' =>
      array (
        0 => 'Applix Words document',
      ),
      'e' =>
      array (
        0 => 'aw',
      ),
    ),
    'application/x-archive' =>
    array (
      'desc' =>
      array (
        0 => 'AR archive',
      ),
      'e' =>
      array (
        0 => 'a',
        1 => 'ar',
        2 => 'lib',
      ),
    ),
    'application/x-arj' =>
    array (
      'desc' =>
      array (
        0 => 'ARJ archive',
        1 => 'ARJ: Archived by Robert Jung',
      ),
      'e' =>
      array (
        0 => 'arj',
      ),
    ),
    'application/x-asar' =>
    array (
      'desc' =>
      array (
        0 => 'Electron Archive (ASAR)',
        1 => 'ASAR: Atom Shell Archive Format',
      ),
      'e' =>
      array (
        0 => 'asar',
      ),
    ),
    'application/x-asp' =>
    array (
      'desc' =>
      array (
        0 => 'ASP page',
        1 => 'ASP: Active Server Page',
      ),
      'e' =>
      array (
        0 => 'asp',
      ),
    ),
    'application/x-atari-2600-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Atari 2600 ROM',
      ),
      'e' =>
      array (
        0 => 'a26',
      ),
    ),
    'application/x-atari-5200-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Atari 5200 ROM',
      ),
      'e' =>
      array (
        0 => 'a52',
      ),
    ),
    'application/x-atari-7800-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Atari 7800 ROM',
      ),
      'e' =>
      array (
        0 => 'a78',
      ),
    ),
    'application/x-atari-lynx-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Atari Lynx ROM',
      ),
      'e' =>
      array (
        0 => 'lnx',
      ),
    ),
    'application/x-authorware-bin' =>
    array (
      'e' =>
      array (
        0 => 'aab',
        1 => 'x32',
        2 => 'u32',
        3 => 'vox',
      ),
    ),
    'application/x-authorware-map' =>
    array (
      'e' =>
      array (
        0 => 'aam',
      ),
    ),
    'application/x-authorware-seg' =>
    array (
      'e' =>
      array (
        0 => 'aas',
      ),
    ),
    'application/x-bat' =>
    array (
      'a' =>
      array (
        0 => 'application/bat',
        1 => 'application/x-msdos-program',
        2 => 'text/x-msdos-batch',
      ),
      'desc' =>
      array (
        0 => 'DOS/Windows batch file',
      ),
      'e' =>
      array (
        0 => 'bat',
        1 => 'cmd',
      ),
    ),
    'application/x-bcpio' =>
    array (
      'desc' =>
      array (
        0 => 'BCPIO archive',
        1 => 'BCPIO: Binary CPIO',
      ),
      'e' =>
      array (
        0 => 'bcpio',
        1 => 'cpio',
      ),
    ),
    'application/x-bittorrent' =>
    array (
      'desc' =>
      array (
        0 => 'BitTorrent seed file',
      ),
      'e' =>
      array (
        0 => 'torrent',
      ),
    ),
    'application/x-blender' =>
    array (
      'desc' =>
      array (
        0 => 'Blender scene',
      ),
      'e' =>
      array (
        0 => 'blend',
        1 => 'blender',
      ),
    ),
    'application/x-blorb' =>
    array (
      'e' =>
      array (
        0 => 'blb',
        1 => 'blorb',
      ),
    ),
    'application/x-bps-patch' =>
    array (
      'desc' =>
      array (
        0 => 'BPS patch',
        1 => 'BPS: Binary Patching System',
      ),
      'e' =>
      array (
        0 => 'bps',
      ),
    ),
    'application/x-brotli' =>
    array (
      'a' =>
      array (
        0 => 'application/brotli',
      ),
      'desc' =>
      array (
        0 => 'Brotli archive',
      ),
      'e' =>
      array (
        0 => 'br',
      ),
    ),
    'application/x-brotli-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (brotli-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.br',
        1 => 'tbr',
      ),
    ),
    'application/x-bsdiff' =>
    array (
      'desc' =>
      array (
        0 => 'Binary differences between files',
      ),
      'e' =>
      array (
        0 => 'bsdiff',
      ),
    ),
    'application/x-bzdvi' =>
    array (
      'desc' =>
      array (
        0 => 'TeX DVI document (bzip2-compressed)',
      ),
      'e' =>
      array (
        0 => 'dvi.bz2',
      ),
    ),
    'application/x-bzip1' =>
    array (
      'desc' =>
      array (
        0 => 'Bzip1 archive',
      ),
      'e' =>
      array (
        0 => 'bz',
      ),
    ),
    'application/x-bzip1-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (bzip1-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.bz',
        1 => 'tbz',
      ),
    ),
    'application/x-bzip2' =>
    array (
      'a' =>
      array (
        0 => 'application/bzip2',
        1 => 'application/x-bzip',
      ),
      'desc' =>
      array (
        0 => 'Bzip2 archive',
      ),
      'e' =>
      array (
        0 => 'bz2',
        1 => 'boz',
      ),
    ),
    'application/x-bzip2-compressed-tar' =>
    array (
      'a' =>
      array (
        0 => 'application/x-bzip-compressed-tar',
      ),
      'desc' =>
      array (
        0 => 'Tar archive (bzip2-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.bz2',
        1 => 'tbz2',
        2 => 'tb2',
      ),
    ),
    'application/x-bzip3-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (bzip3-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.bz3',
        1 => 'tbz3',
      ),
    ),
    'application/x-bzpdf' =>
    array (
      'desc' =>
      array (
        0 => 'PDF document (bzip2-compressed)',
      ),
      'e' =>
      array (
        0 => 'pdf.bz2',
      ),
    ),
    'application/x-bzpostscript' =>
    array (
      'desc' =>
      array (
        0 => 'PostScript document (bzip2-compressed)',
      ),
      'e' =>
      array (
        0 => 'ps.bz2',
      ),
    ),
    'application/x-cb7' =>
    array (
      'desc' =>
      array (
        0 => 'Comic book archive (7z container)',
      ),
      'e' =>
      array (
        0 => 'cb7',
      ),
    ),
    'application/x-cbt' =>
    array (
      'desc' =>
      array (
        0 => 'Comic book archive (tar container)',
      ),
      'e' =>
      array (
        0 => 'cbt',
      ),
    ),
    'application/x-ccmx' =>
    array (
      'desc' =>
      array (
        0 => 'CCMX color correction file',
      ),
      'e' =>
      array (
        0 => 'ccmx',
      ),
    ),
    'application/x-cdf' =>
    array (
      'a' =>
      array (
        0 => 'application/x-cda',
        1 => 'audio/x-cda',
      ),
      'desc' =>
      array (
        0 => 'Audio CD track information',
        1 => 'CD: Compact Disc',
      ),
      'e' =>
      array (
        0 => 'cda',
      ),
    ),
    'application/x-cdlink' =>
    array (
      'e' =>
      array (
        0 => 'vcd',
      ),
    ),
    'application/x-cdrdao-toc' =>
    array (
      'desc' =>
      array (
        0 => 'CD Table Of Contents',
      ),
      'e' =>
      array (
        0 => 'toc',
      ),
    ),
    'application/x-cfs-compressed' =>
    array (
      'e' =>
      array (
        0 => 'cfs',
      ),
    ),
    'application/x-chat' =>
    array (
      'e' =>
      array (
        0 => 'chat',
      ),
    ),
    'application/x-chip8-octo-source' =>
    array (
      'desc' =>
      array (
        0 => 'CHIP-8 Octo source',
      ),
      'e' =>
      array (
        0 => '8o',
      ),
    ),
    'application/x-chip8-program' =>
    array (
      'desc' =>
      array (
        0 => 'CHIP-8 program',
      ),
      'e' =>
      array (
        0 => 'ch8',
        1 => 'sc8',
        2 => 'xo8',
      ),
    ),
    'application/x-cisco-vpn-settings' =>
    array (
      'desc' =>
      array (
        0 => 'Cisco VPN settings',
      ),
      'e' =>
      array (
        0 => 'pcf',
      ),
    ),
    'application/x-cmx3600-edl' =>
    array (
      'desc' =>
      array (
        0 => 'CMX-3600 edit decision list',
        1 => 'CMX: Columbia broadcasting system, Memorex, and eXperimental',
      ),
      'e' =>
      array (
        0 => 'edl',
      ),
    ),
    'application/x-coff' =>
    array (
      'desc' =>
      array (
        0 => 'Windows object code',
      ),
      'e' =>
      array (
        0 => 'o',
        1 => 'obj',
      ),
    ),
    'application/x-commodore-crt' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore cartridge',
      ),
      'e' =>
      array (
        0 => 'crt',
      ),
    ),
    'application/x-commodore-d64-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 1571 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'd64',
      ),
    ),
    'application/x-commodore-d71-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 1571 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'd71',
      ),
    ),
    'application/x-commodore-d80-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 8050 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'd80',
      ),
    ),
    'application/x-commodore-d81-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 1581 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'd81',
      ),
    ),
    'application/x-commodore-d82-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 8250 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'd82',
      ),
    ),
    'application/x-commodore-d90-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore D9090/D9060 hard disk image',
      ),
      'e' =>
      array (
        0 => 'd90',
      ),
    ),
    'application/x-commodore-g64-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 1541 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'g64',
      ),
    ),
    'application/x-commodore-g71-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 1571 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'g71',
      ),
    ),
    'application/x-commodore-tape' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore tape image',
      ),
      'e' =>
      array (
        0 => 'tap',
        1 => 't64',
      ),
    ),
    'application/x-commodore-x64-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore C64 headered disk image',
      ),
      'e' =>
      array (
        0 => 'x64',
      ),
    ),
    'application/x-compress' =>
    array (
      'desc' =>
      array (
        0 => 'UNIX-compressed file',
      ),
      'e' =>
      array (
        0 => 'z',
      ),
    ),
    'application/x-compressed-iso' =>
    array (
      'desc' =>
      array (
        0 => 'Compressed CD image',
      ),
      'e' =>
      array (
        0 => 'cso',
      ),
    ),
    'application/x-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (gzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.gz',
        1 => 'tgz',
      ),
    ),
    'application/x-conference' =>
    array (
      'e' =>
      array (
        0 => 'nsc',
      ),
    ),
    'application/x-cpio' =>
    array (
      'desc' =>
      array (
        0 => 'CPIO archive',
      ),
      'e' =>
      array (
        0 => 'cpio',
      ),
    ),
    'application/x-cpio-compressed' =>
    array (
      'desc' =>
      array (
        0 => 'CPIO archive (gzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'cpio.gz',
      ),
    ),
    'application/x-csh' =>
    array (
      'e' =>
      array (
        0 => 'csh',
      ),
    ),
    'application/x-cue' =>
    array (
      'desc' =>
      array (
        0 => 'CD image cuesheet',
      ),
      'e' =>
      array (
        0 => 'cue',
      ),
    ),
    'application/x-dar' =>
    array (
      'desc' =>
      array (
        0 => 'DAR archive',
        1 => 'DAR: Disk ARchive',
      ),
      'e' =>
      array (
        0 => 'dar',
      ),
    ),
    'application/x-designer' =>
    array (
      'desc' =>
      array (
        0 => 'Qt Designer interface document',
      ),
      'e' =>
      array (
        0 => 'ui',
      ),
    ),
    'application/x-desktop' =>
    array (
      'a' =>
      array (
        0 => 'application/x-gnome-app-info',
      ),
      'desc' =>
      array (
        0 => 'Desktop entry',
      ),
      'e' =>
      array (
        0 => 'desktop',
        1 => 'kdelnk',
      ),
    ),
    'application/x-dgc-compressed' =>
    array (
      'e' =>
      array (
        0 => 'dgc',
      ),
    ),
    'application/x-dia-diagram' =>
    array (
      'desc' =>
      array (
        0 => 'Dia diagram',
      ),
      'e' =>
      array (
        0 => 'dia',
      ),
    ),
    'application/x-dia-shape' =>
    array (
      'desc' =>
      array (
        0 => 'Dia shape',
      ),
      'e' =>
      array (
        0 => 'shape',
      ),
    ),
    'application/x-director' =>
    array (
      'e' =>
      array (
        0 => 'dir',
        1 => 'dcr',
        2 => 'dxr',
        3 => 'cst',
        4 => 'cct',
        5 => 'cxt',
        6 => 'w3d',
        7 => 'fgd',
        8 => 'swa',
      ),
    ),
    'application/x-discjuggler-cd-image' =>
    array (
      'desc' =>
      array (
        0 => 'Padus DiscJuggler CD image',
      ),
      'e' =>
      array (
        0 => 'cdi',
      ),
    ),
    'application/x-doom' =>
    array (
      'e' =>
      array (
        0 => 'wad',
      ),
    ),
    'application/x-doom-wad' =>
    array (
      'desc' =>
      array (
        0 => 'Doom WAD file',
        1 => 'WAD: Where\'s All the Data',
      ),
      'e' =>
      array (
        0 => 'wad',
      ),
    ),
    'application/x-dosexec' =>
    array (
      'desc' =>
      array (
        0 => 'DOS executable',
        1 => 'DOS: Disk Operating System',
      ),
      'e' =>
      array (
        0 => 'exe',
      ),
    ),
    'application/x-dreamcast-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Dreamcast disc image',
      ),
      'e' =>
      array (
        0 => 'iso',
        1 => 'mdf',
      ),
    ),
    'application/x-dtbncx+xml' =>
    array (
      'e' =>
      array (
        0 => 'ncx',
      ),
    ),
    'application/x-dtbook+xml' =>
    array (
      'e' =>
      array (
        0 => 'dtb',
      ),
    ),
    'application/x-dtbresource+xml' =>
    array (
      'e' =>
      array (
        0 => 'res',
      ),
    ),
    'application/x-dvi' =>
    array (
      'desc' =>
      array (
        0 => 'TeX DVI document',
        1 => 'DVI: Device independent file format',
      ),
      'e' =>
      array (
        0 => 'dvi',
      ),
    ),
    'application/x-e-theme' =>
    array (
      'desc' =>
      array (
        0 => 'Enlightenment theme',
      ),
      'e' =>
      array (
        0 => 'etheme',
      ),
    ),
    'application/x-efi-linux-kernel' =>
    array (
      'desc' =>
      array (
        0 => 'Linux kernel with EFI stub',
        1 => 'EFI: Extensible Firmware Interface',
      ),
      'e' =>
      array (
        0 => 'efi',
      ),
    ),
    'application/x-egon' =>
    array (
      'desc' =>
      array (
        0 => 'Egon Animator animation',
      ),
      'e' =>
      array (
        0 => 'egon',
      ),
    ),
    'application/x-envoy' =>
    array (
      'e' =>
      array (
        0 => 'evy',
      ),
    ),
    'application/x-eris-link+cbor' =>
    array (
      'desc' =>
      array (
        0 => 'ERIS Link',
        1 => 'ERIS: Encoding for Robust Immutable Storage',
      ),
      'e' =>
      array (
        0 => 'eris',
      ),
    ),
    'application/x-esri-spatially-enabled-db' =>
    array (
      'desc' =>
      array (
        0 => 'Esri spatially-enabled SQLite database',
      ),
      'e' =>
      array (
        0 => 'sqlite',
        1 => 'sqlite3',
      ),
    ),
    'application/x-eva' =>
    array (
      'e' =>
      array (
        0 => 'eva',
      ),
    ),
    'application/x-excellon' =>
    array (
      'desc' =>
      array (
        0 => 'Excellon drill file',
      ),
      'e' =>
      array (
        0 => 'drl',
      ),
    ),
    'application/x-fds-disk' =>
    array (
      'desc' =>
      array (
        0 => 'Nintendo FDS disk image',
        1 => 'FDS: Famicom Disk System',
      ),
      'e' =>
      array (
        0 => 'fds',
      ),
    ),
    'application/x-fictionbook+xml' =>
    array (
      'a' =>
      array (
        0 => 'application/x-fictionbook',
      ),
      'desc' =>
      array (
        0 => 'FictionBook document',
      ),
      'e' =>
      array (
        0 => 'fb2',
      ),
    ),
    'application/x-fishscript' =>
    array (
      'a' =>
      array (
        0 => 'text/x-fish',
      ),
      'desc' =>
      array (
        0 => 'Fish shell script',
      ),
      'e' =>
      array (
        0 => 'fish',
      ),
    ),
    'application/x-fluid' =>
    array (
      'desc' =>
      array (
        0 => 'FLTK Fluid file',
        1 => 'FLTK: Fast Light Toolkit',
      ),
      'e' =>
      array (
        0 => 'fl',
      ),
    ),
    'application/x-font-afm' =>
    array (
      'desc' =>
      array (
        0 => 'Adobe font metrics',
      ),
      'e' =>
      array (
        0 => 'afm',
      ),
    ),
    'application/x-font-bdf' =>
    array (
      'desc' =>
      array (
        0 => 'BDF font',
      ),
      'e' =>
      array (
        0 => 'bdf',
      ),
    ),
    'application/x-font-ghostscript' =>
    array (
      'e' =>
      array (
        0 => 'gsf',
      ),
    ),
    'application/x-font-linux-psf' =>
    array (
      'desc' =>
      array (
        0 => 'Linux PSF console font',
        1 => 'PSF: PC Screen Font',
      ),
      'e' =>
      array (
        0 => 'psf',
      ),
    ),
    'application/x-font-pcf' =>
    array (
      'desc' =>
      array (
        0 => 'PCF font',
        1 => 'PCF: Portable Compiled Format',
      ),
      'e' =>
      array (
        0 => 'pcf',
        1 => 'pcf.z',
        2 => 'pcf.gz',
      ),
    ),
    'application/x-font-snf' =>
    array (
      'e' =>
      array (
        0 => 'snf',
      ),
    ),
    'application/x-font-speedo' =>
    array (
      'desc' =>
      array (
        0 => 'Speedo font',
      ),
      'e' =>
      array (
        0 => 'spd',
      ),
    ),
    'application/x-font-ttx' =>
    array (
      'desc' =>
      array (
        0 => 'TrueType XML font',
      ),
      'e' =>
      array (
        0 => 'ttx',
      ),
    ),
    'application/x-font-type1' =>
    array (
      'desc' =>
      array (
        0 => 'PostScript type-1 font',
      ),
      'e' =>
      array (
        0 => 'pfa',
        1 => 'pfb',
        2 => 'pfm',
        3 => 'afm',
        4 => 'gsf',
      ),
    ),
    'application/x-freearc' =>
    array (
      'e' =>
      array (
        0 => 'arc',
      ),
    ),
    'application/x-freedesktop-appstream-component' =>
    array (
      'desc' =>
      array (
        0 => 'AppStream software component',
      ),
      'e' =>
      array (
        0 => 'metainfo.xml',
        1 => 'appdata.xml',
      ),
    ),
    'application/x-freedesktop-appstream-releases' =>
    array (
      'desc' =>
      array (
        0 => 'AppStream releases information',
      ),
      'e' =>
      array (
        0 => 'releases.xml',
      ),
    ),
    'application/x-futuresplash' =>
    array (
      'e' =>
      array (
        0 => 'spl',
      ),
    ),
    'application/x-gameboy-color-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Game Boy Color ROM',
      ),
      'e' =>
      array (
        0 => 'gbc',
        1 => 'cgb',
      ),
    ),
    'application/x-gameboy-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Game Boy ROM',
      ),
      'e' =>
      array (
        0 => 'gb',
        1 => 'sgb',
      ),
    ),
    'application/x-gamecube-rom' =>
    array (
      'a' =>
      array (
        0 => 'application/x-gamecube-iso-image',
      ),
      'desc' =>
      array (
        0 => 'GameCube disc image',
      ),
      'e' =>
      array (
        0 => 'rvz',
        1 => 'wia',
        2 => 'iso',
      ),
    ),
    'application/x-gamegear-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Game Gear ROM',
      ),
      'e' =>
      array (
        0 => 'gg',
      ),
    ),
    'application/x-gba-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Game Boy Advance ROM',
      ),
      'e' =>
      array (
        0 => 'gba',
        1 => 'agb',
      ),
    ),
    'application/x-gca-compressed' =>
    array (
      'e' =>
      array (
        0 => 'gca',
      ),
    ),
    'application/x-gd-rom-cue' =>
    array (
      'desc' =>
      array (
        0 => 'GD-ROM image cuesheet',
      ),
      'e' =>
      array (
        0 => 'gdi',
      ),
    ),
    'application/x-gdal-vrt+xml' =>
    array (
      'desc' =>
      array (
        0 => 'GDAL virtual raster',
      ),
      'e' =>
      array (
        0 => 'vrt',
      ),
    ),
    'application/x-genesis-32x-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Genesis 32X ROM',
      ),
      'e' =>
      array (
        0 => '32x',
        1 => 'mdx',
      ),
    ),
    'application/x-genesis-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Genesis ROM',
      ),
      'e' =>
      array (
        0 => 'gen',
        1 => 'md',
        2 => '68k',
        3 => 'sgd',
      ),
    ),
    'application/x-genesis-rom-smd' =>
    array (
      'desc' =>
      array (
        0 => 'Genesis ROM (SMD dump)',
        1 => 'SMD: Super Magic Drive',
      ),
      'e' =>
      array (
        0 => 'smd',
      ),
    ),
    'application/x-gerber-job' =>
    array (
      'desc' =>
      array (
        0 => 'Gerber job file',
      ),
      'e' =>
      array (
        0 => 'gbrjob',
      ),
    ),
    'application/x-gettext-translation' =>
    array (
      'desc' =>
      array (
        0 => 'Translated messages (machine-readable)',
      ),
      'e' =>
      array (
        0 => 'gmo',
        1 => 'mo',
      ),
    ),
    'application/x-git-bundle' =>
    array (
      'desc' =>
      array (
        0 => 'Git bundle',
      ),
      'e' =>
      array (
        0 => 'bundle',
        1 => 'gitbundle',
        2 => 'bdl',
      ),
    ),
    'application/x-glade' =>
    array (
      'desc' =>
      array (
        0 => 'Glade project',
      ),
      'e' =>
      array (
        0 => 'glade',
      ),
    ),
    'application/x-glulx' =>
    array (
      'e' =>
      array (
        0 => 'ulx',
      ),
    ),
    'application/x-gnucash' =>
    array (
      'desc' =>
      array (
        0 => 'GnuCash financial data',
      ),
      'e' =>
      array (
        0 => 'gnucash',
        1 => 'gnc',
        2 => 'xac',
      ),
    ),
    'application/x-gnumeric' =>
    array (
      'desc' =>
      array (
        0 => 'Gnumeric spreadsheet',
      ),
      'e' =>
      array (
        0 => 'gnumeric',
      ),
    ),
    'application/x-gnupg-private-key' =>
    array (
      'desc' =>
      array (
        0 => 'GnuPG private key',
      ),
      'e' =>
      array (
        0 => 'key',
      ),
    ),
    'application/x-gnuplot' =>
    array (
      'desc' =>
      array (
        0 => 'Gnuplot document',
      ),
      'e' =>
      array (
        0 => 'gp',
        1 => 'gplt',
        2 => 'gnuplot',
      ),
    ),
    'application/x-go-sgf' =>
    array (
      'desc' =>
      array (
        0 => 'SGF record',
        1 => 'SGF: Smart Game Format',
      ),
      'e' =>
      array (
        0 => 'sgf',
      ),
    ),
    'application/x-gramps-xml' =>
    array (
      'e' =>
      array (
        0 => 'gramps',
      ),
    ),
    'application/x-graphite' =>
    array (
      'desc' =>
      array (
        0 => 'Graphite scientific graph',
      ),
      'e' =>
      array (
        0 => 'gra',
      ),
    ),
    'application/x-gtk-builder' =>
    array (
      'desc' =>
      array (
        0 => 'GTK+ Builder interface document',
      ),
      'e' =>
      array (
        0 => 'ui',
      ),
    ),
    'application/x-gz-font-linux-psf' =>
    array (
      'desc' =>
      array (
        0 => 'Linux PSF console font (gzip-compressed)',
        1 => 'PSF: PC Screen Font',
      ),
      'e' =>
      array (
        0 => 'psf.gz',
      ),
    ),
    'application/x-gzdvi' =>
    array (
      'desc' =>
      array (
        0 => 'TeX DVI document (gzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'dvi.gz',
      ),
    ),
    'application/x-gzpdf' =>
    array (
      'desc' =>
      array (
        0 => 'PDF document (gzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'pdf.gz',
      ),
    ),
    'application/x-gzpostscript' =>
    array (
      'desc' =>
      array (
        0 => 'PostScript document (gzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'ps.gz',
      ),
    ),
    'application/x-hdf' =>
    array (
      'desc' =>
      array (
        0 => 'HDF document',
        1 => 'HDF: Hierarchical Data Format',
      ),
      'e' =>
      array (
        0 => 'hdf',
        1 => 'hdf4',
        2 => 'h4',
        3 => 'hdf5',
        4 => 'h5',
      ),
    ),
    'application/x-hfe-floppy-image' =>
    array (
      'a' =>
      array (
        0 => 'application/x-hfe-file',
      ),
      'desc' =>
      array (
        0 => 'HFE floppy disk image',
        1 => 'HFE: HxC Floppy Emulator',
      ),
      'e' =>
      array (
        0 => 'hfe',
      ),
    ),
    'application/x-hwp' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.haansoft-hwp',
      ),
      'desc' =>
      array (
        0 => 'Hancom HWP document',
      ),
      'e' =>
      array (
        0 => 'hwp',
      ),
    ),
    'application/x-hwpx' =>
    array (
      'a' =>
      array (
        0 => 'application/hwp+zip',
        1 => 'application/vnd.hancom.hwpx',
        2 => 'application/x-hwp+zip',
      ),
      'desc' =>
      array (
        0 => 'Hancom HWPX document',
      ),
      'e' =>
      array (
        0 => 'hwpx',
      ),
    ),
    'application/x-hwt' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.haansoft-hwt',
      ),
      'desc' =>
      array (
        0 => 'Hancom HWP document template',
      ),
      'e' =>
      array (
        0 => 'hwt',
      ),
    ),
    'application/x-ica' =>
    array (
      'desc' =>
      array (
        0 => 'Citrix ICA settings file',
        1 => 'ICA: Independent Computing Architecture',
      ),
      'e' =>
      array (
        0 => 'ica',
      ),
    ),
    'application/x-inary' =>
    array (
      'desc' =>
      array (
        0 => 'Inary package',
      ),
      'e' =>
      array (
        0 => 'inary',
      ),
    ),
    'application/x-install-instructions' =>
    array (
      'e' =>
      array (
        0 => 'install',
      ),
    ),
    'application/x-ips-patch' =>
    array (
      'desc' =>
      array (
        0 => 'IPS patch',
        1 => 'IPS: International Patching System',
      ),
      'e' =>
      array (
        0 => 'ips',
      ),
    ),
    'application/x-iso9660-appimage' =>
    array (
      'desc' =>
      array (
        0 => 'AppImage application bundle',
      ),
      'e' =>
      array (
        0 => 'appimage',
      ),
    ),
    'application/x-it87' =>
    array (
      'desc' =>
      array (
        0 => 'IT 8.7 color calibration file',
      ),
      'e' =>
      array (
        0 => 'it87',
      ),
    ),
    'application/x-java' =>
    array (
      'a' =>
      array (
        0 => 'application/java',
        1 => 'application/java-byte-code',
        2 => 'application/java-vm',
        3 => 'application/x-class-file',
        4 => 'application/x-java-class',
        5 => 'application/x-java-vm',
      ),
      'desc' =>
      array (
        0 => 'Java class',
      ),
      'e' =>
      array (
        0 => 'class',
      ),
    ),
    'application/x-java-jce-keystore' =>
    array (
      'desc' =>
      array (
        0 => 'Java JCE keystore',
        1 => 'JCE: Java Cryptography Extension',
      ),
      'e' =>
      array (
        0 => 'jceks',
      ),
    ),
    'application/x-java-jnlp-file' =>
    array (
      'desc' =>
      array (
        0 => 'JNLP file',
        1 => 'JNLP: Java Network Launching Protocol',
      ),
      'e' =>
      array (
        0 => 'jnlp',
      ),
    ),
    'application/x-java-keystore' =>
    array (
      'desc' =>
      array (
        0 => 'Java keystore',
      ),
      'e' =>
      array (
        0 => 'jks',
        1 => 'ks',
      ),
    ),
    'application/x-java-pack200' =>
    array (
      'desc' =>
      array (
        0 => 'Pack200 Java archive',
      ),
      'e' =>
      array (
        0 => 'pack',
      ),
    ),
    'application/x-jbuilder-project' =>
    array (
      'desc' =>
      array (
        0 => 'JBuilder project',
      ),
      'e' =>
      array (
        0 => 'jpr',
        1 => 'jpx',
      ),
    ),
    'application/x-josm-session+xml' =>
    array (
      'desc' =>
      array (
        0 => 'JOSM session',
      ),
      'e' =>
      array (
        0 => 'jos',
      ),
    ),
    'application/x-josm-session+zip' =>
    array (
      'desc' =>
      array (
        0 => 'JOSM session archive',
      ),
      'e' =>
      array (
        0 => 'joz',
      ),
    ),
    'application/x-karbon' =>
    array (
      'desc' =>
      array (
        0 => 'Karbon14 drawing',
      ),
      'e' =>
      array (
        0 => 'karbon',
      ),
    ),
    'application/x-kchart' =>
    array (
      'desc' =>
      array (
        0 => 'KChart chart',
      ),
      'e' =>
      array (
        0 => 'chrt',
      ),
    ),
    'application/x-keepass' =>
    array (
      'desc' =>
      array (
        0 => 'KeePass v1.x KDB database',
        1 => 'KDB: Keepass DataBase',
      ),
      'e' =>
      array (
        0 => 'kdb',
      ),
    ),
    'application/x-keepass2' =>
    array (
      'desc' =>
      array (
        0 => 'KeePass v2.x KDBX database',
        1 => 'KDBX: Keepass DataBase eXtensible markup language',
      ),
      'e' =>
      array (
        0 => 'kdbx',
      ),
    ),
    'application/x-kexi-connectiondata' =>
    array (
      'desc' =>
      array (
        0 => 'Kexi settings',
      ),
      'e' =>
      array (
        0 => 'kexic',
      ),
    ),
    'application/x-kexiproject-shortcut' =>
    array (
      'desc' =>
      array (
        0 => 'Kexi shortcut',
      ),
      'e' =>
      array (
        0 => 'kexis',
      ),
    ),
    'application/x-kexiproject-sqlite2' =>
    array (
      'desc' =>
      array (
        0 => 'Kexi database file',
      ),
      'e' =>
      array (
        0 => 'kexi',
      ),
    ),
    'application/x-kexiproject-sqlite3' =>
    array (
      'a' =>
      array (
        0 => 'application/x-vnd.kde.kexi',
        1 => 'application/x-kexiproject-sqlite',
      ),
      'desc' =>
      array (
        0 => 'Kexi database file',
      ),
      'e' =>
      array (
        0 => 'kexi',
      ),
    ),
    'application/x-kformula' =>
    array (
      'desc' =>
      array (
        0 => 'KFormula formula',
      ),
      'e' =>
      array (
        0 => 'kfo',
      ),
    ),
    'application/x-killustrator' =>
    array (
      'desc' =>
      array (
        0 => 'KIllustrator drawing',
      ),
      'e' =>
      array (
        0 => 'kil',
      ),
    ),
    'application/x-kivio' =>
    array (
      'desc' =>
      array (
        0 => 'Kivio flowchart',
      ),
      'e' =>
      array (
        0 => 'flw',
      ),
    ),
    'application/x-kontour' =>
    array (
      'desc' =>
      array (
        0 => 'Kontour drawing',
      ),
      'e' =>
      array (
        0 => 'kon',
      ),
    ),
    'application/x-kpovmodeler' =>
    array (
      'desc' =>
      array (
        0 => 'KPovModeler scene',
      ),
      'e' =>
      array (
        0 => 'kpm',
      ),
    ),
    'application/x-kpresenter' =>
    array (
      'desc' =>
      array (
        0 => 'KPresenter presentation',
      ),
      'e' =>
      array (
        0 => 'kpr',
        1 => 'kpt',
      ),
    ),
    'application/x-krita' =>
    array (
      'desc' =>
      array (
        0 => 'Krita document',
      ),
      'e' =>
      array (
        0 => 'kra',
        1 => 'krz',
      ),
    ),
    'application/x-kryoflux-stream' =>
    array (
      'desc' =>
      array (
        0 => 'KryoFlux stream file',
      ),
      'e' =>
      array (
        0 => 'raw',
      ),
    ),
    'application/x-kspread' =>
    array (
      'desc' =>
      array (
        0 => 'KSpread spreadsheet',
      ),
      'e' =>
      array (
        0 => 'ksp',
      ),
    ),
    'application/x-kudesigner' =>
    array (
      'desc' =>
      array (
        0 => 'Kugar report template',
      ),
      'e' =>
      array (
        0 => 'kut',
        1 => 'ktf',
      ),
    ),
    'application/x-kugar' =>
    array (
      'desc' =>
      array (
        0 => 'Kugar data file',
      ),
      'e' =>
      array (
        0 => 'kud',
        1 => 'kdf',
      ),
    ),
    'application/x-kword' =>
    array (
      'desc' =>
      array (
        0 => 'KWord document',
      ),
      'e' =>
      array (
        0 => 'kwd',
        1 => 'kwt',
      ),
    ),
    'application/x-latex' =>
    array (
      'e' =>
      array (
        0 => 'latex',
      ),
    ),
    'application/x-lha' =>
    array (
      'a' =>
      array (
        0 => 'application/x-lzh-compressed',
      ),
      'desc' =>
      array (
        0 => 'LHA archive',
      ),
      'e' =>
      array (
        0 => 'lha',
        1 => 'lzh',
      ),
    ),
    'application/x-lhz' =>
    array (
      'desc' =>
      array (
        0 => 'LHZ archive',
      ),
      'e' =>
      array (
        0 => 'lhz',
      ),
    ),
    'application/x-lmdb' =>
    array (
      'desc' =>
      array (
        0 => 'LMDB database',
        1 => 'LMDB: Lightning Memory-Mapped Database',
      ),
      'e' =>
      array (
        0 => 'mdb',
        1 => 'lmdb',
      ),
    ),
    'application/x-lowresnx-program' =>
    array (
      'desc' =>
      array (
        0 => 'LowRes NX program',
      ),
      'e' =>
      array (
        0 => 'nx',
      ),
    ),
    'application/x-lrzip' =>
    array (
      'desc' =>
      array (
        0 => 'Lrzip archive',
        1 => 'Lrzip: Long Range Zip',
      ),
      'e' =>
      array (
        0 => 'lrz',
      ),
    ),
    'application/x-lrzip-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (lrzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.lrz',
        1 => 'tlrz',
      ),
    ),
    'application/x-lx-executable' =>
    array (
      'desc' =>
      array (
        0 => '32-bit DOS executable',
        1 => 'DOS: Disk Operating System',
      ),
      'e' =>
      array (
        0 => 'exe',
        1 => '386',
        2 => 'dll',
        3 => 'sys',
        4 => 'vxd',
      ),
    ),
    'application/x-lyx' =>
    array (
      'a' =>
      array (
        0 => 'text/x-lyx',
      ),
      'desc' =>
      array (
        0 => 'LyX document',
      ),
      'e' =>
      array (
        0 => 'lyx',
      ),
    ),
    'application/x-lz4' =>
    array (
      'desc' =>
      array (
        0 => 'LZ4 archive',
      ),
      'e' =>
      array (
        0 => 'lz4',
      ),
    ),
    'application/x-lz4-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (LZ4-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.lz4',
      ),
    ),
    'application/x-lzip' =>
    array (
      'desc' =>
      array (
        0 => 'Lzip archive',
      ),
      'e' =>
      array (
        0 => 'lz',
      ),
    ),
    'application/x-lzip-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (lzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.lz',
      ),
    ),
    'application/x-lzma' =>
    array (
      'desc' =>
      array (
        0 => 'LZMA archive',
        1 => 'LZMA: Lempel-Ziv-Markov chain-Algorithm',
      ),
      'e' =>
      array (
        0 => 'lzma',
      ),
    ),
    'application/x-lzma-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (LZMA-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.lzma',
        1 => 'tlz',
      ),
    ),
    'application/x-lzop' =>
    array (
      'desc' =>
      array (
        0 => 'LZO archive',
        1 => 'LZO: Lempel-Ziv-Oberhumer',
      ),
      'e' =>
      array (
        0 => 'lzo',
      ),
    ),
    'application/x-lzpdf' =>
    array (
      'desc' =>
      array (
        0 => 'PDF document (lzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'pdf.lz',
      ),
    ),
    'application/x-m4' =>
    array (
      'desc' =>
      array (
        0 => 'M4 macro',
      ),
      'e' =>
      array (
        0 => 'm4',
      ),
    ),
    'application/x-mach-binary' =>
    array (
      'desc' =>
      array (
        0 => 'Darwin program',
      ),
      'e' =>
      array (
        0 => 'dylib',
      ),
    ),
    'application/x-magicpoint' =>
    array (
      'desc' =>
      array (
        0 => 'MagicPoint presentation',
      ),
      'e' =>
      array (
        0 => 'mgp',
      ),
    ),
    'application/x-mame-chd' =>
    array (
      'desc' =>
      array (
        0 => 'MAME compressed hard disk image',
      ),
      'e' =>
      array (
        0 => 'chd',
      ),
    ),
    'application/x-mapinfo-mif' =>
    array (
      'desc' =>
      array (
        0 => 'MapInfo interchange data',
      ),
      'e' =>
      array (
        0 => 'mif',
      ),
    ),
    'application/x-markaby' =>
    array (
      'desc' =>
      array (
        0 => 'Markaby script',
      ),
      'e' =>
      array (
        0 => 'mab',
      ),
    ),
    'application/x-mbr-diskimage' =>
    array (
      'desc' =>
      array (
        0 => 'MBR disk image',
        1 => 'MBR: Master Boot Record',
      ),
      'e' =>
      array (
        0 => 'raw',
      ),
    ),
    'application/x-mbtiles' =>
    array (
      'a' =>
      array (
        0 => 'application/x-mbtiles+sql',
      ),
      'desc' =>
      array (
        0 => 'MBTiles tileset',
      ),
      'e' =>
      array (
        0 => 'mbtiles',
        1 => 'sqlite',
      ),
    ),
    'application/x-mds' =>
    array (
      'desc' =>
      array (
        0 => 'Alcohol 120% disc image descriptor',
      ),
      'e' =>
      array (
        0 => 'mds',
      ),
    ),
    'application/x-mie' =>
    array (
      'e' =>
      array (
        0 => 'mie',
      ),
    ),
    'application/x-mif' =>
    array (
      'desc' =>
      array (
        0 => 'Adobe FrameMaker MIF document',
      ),
      'e' =>
      array (
        0 => 'mif',
      ),
    ),
    'application/x-mimearchive' =>
    array (
      'desc' =>
      array (
        0 => 'MHTML web archive',
        1 => 'MHTML: MIME HTML',
      ),
      'e' =>
      array (
        0 => 'mhtml',
        1 => 'mht',
      ),
    ),
    'application/x-mobipocket-ebook' =>
    array (
      'desc' =>
      array (
        0 => 'Mobipocket e-book',
      ),
      'e' =>
      array (
        0 => 'prc',
        1 => 'mobi',
      ),
    ),
    'application/x-modrinth-modpack+zip' =>
    array (
      'desc' =>
      array (
        0 => 'Modrinth Modpack',
      ),
      'e' =>
      array (
        0 => 'mrpack',
      ),
    ),
    'application/x-mpv-edl' =>
    array (
      'desc' =>
      array (
        0 => 'mpv edit decision list',
      ),
      'e' =>
      array (
        0 => 'mpv.edl',
        1 => 'edl',
      ),
    ),
    'application/x-ms-application' =>
    array (
      'e' =>
      array (
        0 => 'application',
      ),
    ),
    'application/x-ms-asx' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-ms-asx',
        1 => 'video/x-ms-asx',
        2 => 'video/x-ms-wmx',
      ),
      'desc' =>
      array (
        0 => 'Microsoft ASX playlist',
      ),
      'e' =>
      array (
        0 => 'asx',
        1 => 'wmx',
      ),
    ),
    'application/x-ms-ne-executable' =>
    array (
      'desc' =>
      array (
        0 => '16-bit Windows program',
      ),
      'e' =>
      array (
        0 => 'exe',
        1 => 'dll',
        2 => 'cpl',
        3 => 'drv',
        4 => 'scr',
      ),
    ),
    'application/x-ms-pdb' =>
    array (
      'desc' =>
      array (
        0 => 'Windows program database',
      ),
      'e' =>
      array (
        0 => 'pdb',
      ),
    ),
    'application/x-ms-shortcut' =>
    array (
      'a' =>
      array (
        0 => 'application/x-win-lnk',
      ),
      'desc' =>
      array (
        0 => 'Windows shortcut',
      ),
      'e' =>
      array (
        0 => 'lnk',
      ),
    ),
    'application/x-ms-wim' =>
    array (
      'desc' =>
      array (
        0 => 'WIM disk image',
        1 => 'WIM: Windows Imaging Format',
      ),
      'e' =>
      array (
        0 => 'wim',
        1 => 'swm',
      ),
    ),
    'application/x-ms-wmd' =>
    array (
      'e' =>
      array (
        0 => 'wmd',
      ),
    ),
    'application/x-ms-wmz' =>
    array (
      'e' =>
      array (
        0 => 'wmz',
      ),
    ),
    'application/x-ms-xbap' =>
    array (
      'e' =>
      array (
        0 => 'xbap',
      ),
    ),
    'application/x-msbinder' =>
    array (
      'e' =>
      array (
        0 => 'obd',
      ),
    ),
    'application/x-mscardfile' =>
    array (
      'e' =>
      array (
        0 => 'crd',
      ),
    ),
    'application/x-msclip' =>
    array (
      'e' =>
      array (
        0 => 'clp',
      ),
    ),
    'application/x-msdownload' =>
    array (
      'a' =>
      array (
        0 => 'application/x-ms-dos-executable',
      ),
      'desc' =>
      array (
        0 => 'Windows or DOS program',
        1 => 'DOS: Disk Operating System',
      ),
      'e' =>
      array (
        0 => 'exe',
        1 => 'dll',
        2 => 'com',
        3 => 'bat',
        4 => 'msi',
        5 => 'cpl',
        6 => 'drv',
        7 => 'scr',
      ),
    ),
    'application/x-msi' =>
    array (
      'desc' =>
      array (
        0 => 'Windows Installer package',
      ),
      'e' =>
      array (
        0 => 'msi',
      ),
    ),
    'application/x-msmediaview' =>
    array (
      'e' =>
      array (
        0 => 'mvb',
        1 => 'm13',
        2 => 'm14',
      ),
    ),
    'application/x-msmoney' =>
    array (
      'e' =>
      array (
        0 => 'mny',
      ),
    ),
    'application/x-mspublisher' =>
    array (
      'e' =>
      array (
        0 => 'pub',
      ),
    ),
    'application/x-msschedule' =>
    array (
      'e' =>
      array (
        0 => 'scd',
      ),
    ),
    'application/x-msterminal' =>
    array (
      'e' =>
      array (
        0 => 'trm',
      ),
    ),
    'application/x-mswinurl' =>
    array (
      'desc' =>
      array (
        0 => 'Internet shortcut',
      ),
      'e' =>
      array (
        0 => 'url',
      ),
    ),
    'application/x-mswrite' =>
    array (
      'desc' =>
      array (
        0 => 'Microsoft Write document',
      ),
      'e' =>
      array (
        0 => 'wri',
      ),
    ),
    'application/x-msx-rom' =>
    array (
      'desc' =>
      array (
        0 => 'MSX ROM',
      ),
      'e' =>
      array (
        0 => 'msx',
      ),
    ),
    'application/x-n64-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Nintendo64 ROM',
      ),
      'e' =>
      array (
        0 => 'n64',
        1 => 'z64',
        2 => 'v64',
      ),
    ),
    'application/x-navi-animation' =>
    array (
      'desc' =>
      array (
        0 => 'Windows animated cursor',
      ),
      'e' =>
      array (
        0 => 'ani',
      ),
    ),
    'application/x-neo-geo-pocket-color-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Neo-Geo Pocket Color ROM',
      ),
      'e' =>
      array (
        0 => 'ngc',
      ),
    ),
    'application/x-neo-geo-pocket-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Neo-Geo Pocket ROM',
      ),
      'e' =>
      array (
        0 => 'ngp',
      ),
    ),
    'application/x-nes-rom' =>
    array (
      'desc' =>
      array (
        0 => 'NES ROM',
      ),
      'e' =>
      array (
        0 => 'nes',
        1 => 'nez',
        2 => 'unf',
        3 => 'unif',
      ),
    ),
    'application/x-netcdf' =>
    array (
      'desc' =>
      array (
        0 => 'Unidata NetCDF document',
        1 => 'NetCDF: Network Common Data Form',
      ),
      'e' =>
      array (
        0 => 'nc',
        1 => 'cdf',
      ),
    ),
    'application/x-netshow-channel' =>
    array (
      'desc' =>
      array (
        0 => 'Windows Media Station file',
      ),
      'e' =>
      array (
        0 => 'nsc',
      ),
    ),
    'application/x-nintendo-3ds-executable' =>
    array (
      'desc' =>
      array (
        0 => 'Nintendo 3DS Executable',
      ),
      'e' =>
      array (
        0 => '3dsx',
      ),
    ),
    'application/x-nintendo-3ds-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Nintendo 3DS ROM',
      ),
      'e' =>
      array (
        0 => '3ds',
        1 => 'cci',
      ),
    ),
    'application/x-nintendo-switch-xci' =>
    array (
      'a' =>
      array (
        0 => 'application/x-nx-xci',
      ),
      'desc' =>
      array (
        0 => 'Nintendo Switch encrypted ROM',
      ),
      'e' =>
      array (
        0 => 'xci',
      ),
    ),
    'application/x-nrg' =>
    array (
      'desc' =>
      array (
        0 => 'Nero Burning ROM disc image',
      ),
      'e' =>
      array (
        0 => 'nrg',
      ),
    ),
    'application/x-ns-proxy-autoconfig' =>
    array (
      'desc' =>
      array (
        0 => 'Proxy Auto-Configuration file',
      ),
      'e' =>
      array (
        0 => 'pac',
      ),
    ),
    'application/x-nuscript' =>
    array (
      'a' =>
      array (
        0 => 'text/x-nushell',
      ),
      'desc' =>
      array (
        0 => 'Nushell script',
      ),
      'e' =>
      array (
        0 => 'nu',
      ),
    ),
    'application/x-nzb' =>
    array (
      'desc' =>
      array (
        0 => 'NewzBin usenet index',
      ),
      'e' =>
      array (
        0 => 'nzb',
      ),
    ),
    'application/x-object' =>
    array (
      'desc' =>
      array (
        0 => 'Object code',
      ),
      'e' =>
      array (
        0 => 'o',
        1 => 'mod',
      ),
    ),
    'application/x-ogr-vrt+xml' =>
    array (
      'desc' =>
      array (
        0 => 'OGR virtual vector dataset',
      ),
      'e' =>
      array (
        0 => 'vrt',
      ),
    ),
    'application/x-oleo' =>
    array (
      'desc' =>
      array (
        0 => 'GNU Oleo spreadsheet',
      ),
      'e' =>
      array (
        0 => 'oleo',
      ),
    ),
    'application/x-openstreetmap-change+xml' =>
    array (
      'desc' =>
      array (
        0 => 'OpenStreetMap change data',
      ),
      'e' =>
      array (
        0 => 'osc',
        1 => 'osc.xml',
      ),
    ),
    'application/x-openvpn-profile' =>
    array (
      'desc' =>
      array (
        0 => 'OpenVPN profile',
      ),
      'e' =>
      array (
        0 => 'openvpn',
        1 => 'ovpn',
      ),
    ),
    'application/x-openzim' =>
    array (
      'desc' =>
      array (
        0 => 'OpenZIM file',
        1 => 'ZIM: Zeno IMproved',
      ),
      'e' =>
      array (
        0 => 'zim',
      ),
    ),
    'application/x-pagemaker' =>
    array (
      'desc' =>
      array (
        0 => 'Adobe PageMaker document',
      ),
      'e' =>
      array (
        0 => 'p65',
        1 => 'pm',
        2 => 'pm6',
        3 => 'pmd',
      ),
    ),
    'application/x-pak' =>
    array (
      'desc' =>
      array (
        0 => 'PAK archive',
      ),
      'e' =>
      array (
        0 => 'pak',
      ),
    ),
    'application/x-par2' =>
    array (
      'desc' =>
      array (
        0 => 'Parchive archive',
        1 => 'Parchive: Parity Volume Set Archive',
      ),
      'e' =>
      array (
        0 => 'par2',
      ),
    ),
    'application/x-partial-download' =>
    array (
      'desc' =>
      array (
        0 => 'Partially downloaded file',
      ),
      'e' =>
      array (
        0 => 'wkdownload',
        1 => 'crdownload',
        2 => 'part',
      ),
    ),
    'application/x-pc-engine-rom' =>
    array (
      'desc' =>
      array (
        0 => 'PC Engine ROM',
      ),
      'e' =>
      array (
        0 => 'pce',
      ),
    ),
    'application/x-pcapng' =>
    array (
      'desc' =>
      array (
        0 => 'PCAPNG packet capture',
        1 => 'PCAPNG: PCAP Next Generation',
      ),
      'e' =>
      array (
        0 => 'pcapng',
        1 => 'scap',
        2 => 'ntar',
      ),
    ),
    'application/x-perl' =>
    array (
      'a' =>
      array (
        0 => 'text/x-perl',
      ),
      'desc' =>
      array (
        0 => 'Perl script',
      ),
      'e' =>
      array (
        0 => 'pl',
        1 => 'pm',
        2 => 'al',
        3 => 'perl',
        4 => 'pod',
        5 => 't',
      ),
    ),
    'application/x-php' =>
    array (
      'a' =>
      array (
        0 => 'application/x-httpd-php',
      ),
      'desc' =>
      array (
        0 => 'PHP script',
      ),
      'e' =>
      array (
        0 => 'php',
        1 => 'php3',
        2 => 'php4',
        3 => 'php5',
        4 => 'phps',
        5 => 'phtml',
      ),
    ),
    'application/x-pico8-rom' =>
    array (
      'desc' =>
      array (
        0 => 'PICO-8 binary code',
      ),
      'e' =>
      array (
        0 => 'p8.rom',
      ),
    ),
    'application/x-pico8-source' =>
    array (
      'desc' =>
      array (
        0 => 'PICO-8 editable code',
      ),
      'e' =>
      array (
        0 => 'p8',
      ),
    ),
    'application/x-pkcs7-certificates' =>
    array (
      'desc' =>
      array (
        0 => 'PKCS#7 certificate bundle',
        1 => 'PKCS: Public-Key Cryptography Standards',
      ),
      'e' =>
      array (
        0 => 'p7b',
        1 => 'spc',
        2 => 'der',
        3 => 'pem',
      ),
    ),
    'application/x-pkcs7-certreqresp' =>
    array (
      'e' =>
      array (
        0 => 'p7r',
      ),
    ),
    'application/x-planperfect' =>
    array (
      'desc' =>
      array (
        0 => 'PlanPerfect spreadsheet',
      ),
      'e' =>
      array (
        0 => 'pln',
      ),
    ),
    'application/x-pocket-word' =>
    array (
      'desc' =>
      array (
        0 => 'Pocket Word document',
      ),
      'e' =>
      array (
        0 => 'psw',
      ),
    ),
    'application/x-powershell' =>
    array (
      'desc' =>
      array (
        0 => 'PowerShell script',
      ),
      'e' =>
      array (
        0 => 'ps1',
      ),
    ),
    'application/x-pw' =>
    array (
      'desc' =>
      array (
        0 => 'Pathetic Writer document',
      ),
      'e' =>
      array (
        0 => 'pw',
      ),
    ),
    'application/x-pwsafe3' =>
    array (
      'desc' =>
      array (
        0 => 'Password Safe V3 database',
      ),
      'e' =>
      array (
        0 => 'psafe3',
      ),
    ),
    'application/x-pwsafe4' =>
    array (
      'desc' =>
      array (
        0 => 'Password Safe V4 database',
      ),
      'e' =>
      array (
        0 => 'psafe4',
      ),
    ),
    'application/x-pyspread-bz-spreadsheet' =>
    array (
      'desc' =>
      array (
        0 => 'Pyspread spreadsheet (bzip2-compressed)',
      ),
      'e' =>
      array (
        0 => 'pys',
      ),
    ),
    'application/x-pyspread-spreadsheet' =>
    array (
      'desc' =>
      array (
        0 => 'Pyspread spreadsheet',
      ),
      'e' =>
      array (
        0 => 'pysu',
      ),
    ),
    'application/x-python-bytecode' =>
    array (
      'desc' =>
      array (
        0 => 'Python bytecode',
      ),
      'e' =>
      array (
        0 => 'pyc',
        1 => 'pyo',
      ),
    ),
    'application/x-python-pickle' =>
    array (
      'desc' =>
      array (
        0 => 'Python pickle',
      ),
      'e' =>
      array (
        0 => 'pickle',
      ),
    ),
    'application/x-qbrew' =>
    array (
      'desc' =>
      array (
        0 => 'QBrew beer recipes',
      ),
      'e' =>
      array (
        0 => 'qbrew',
      ),
    ),
    'application/x-qed-disk' =>
    array (
      'desc' =>
      array (
        0 => 'QEMU QED disk image',
        1 => 'QED: QEMU Enhanced Disk',
      ),
      'e' =>
      array (
        0 => 'qed',
      ),
    ),
    'application/x-qemu-disk' =>
    array (
      'desc' =>
      array (
        0 => 'QEMU QCOW disk image',
        1 => 'QCOW: QEMU Copy On Write',
      ),
      'e' =>
      array (
        0 => 'qcow2',
        1 => 'qcow',
      ),
    ),
    'application/x-qpress' =>
    array (
      'desc' =>
      array (
        0 => 'Qpress archive',
      ),
      'e' =>
      array (
        0 => 'qp',
      ),
    ),
    'application/x-qtiplot' =>
    array (
      'desc' =>
      array (
        0 => 'QtiPlot document',
      ),
      'e' =>
      array (
        0 => 'qti',
        1 => 'qti.gz',
      ),
    ),
    'application/x-quattropro' =>
    array (
      'desc' =>
      array (
        0 => 'Quattro Pro spreadsheet',
      ),
      'e' =>
      array (
        0 => 'wb1',
        1 => 'wb2',
        2 => 'wb3',
        3 => 'qpw',
      ),
    ),
    'application/x-quicktime-media-link' =>
    array (
      'a' =>
      array (
        0 => 'application/x-quicktimeplayer',
      ),
      'desc' =>
      array (
        0 => 'QuickTime playlist',
      ),
      'e' =>
      array (
        0 => 'qtl',
      ),
    ),
    'application/x-qw' =>
    array (
      'desc' =>
      array (
        0 => 'Quicken document',
      ),
      'e' =>
      array (
        0 => 'qif',
      ),
    ),
    'application/x-raw-disk-image-xz-compressed' =>
    array (
      'desc' =>
      array (
        0 => 'Raw disk image (XZ-compressed)',
      ),
      'e' =>
      array (
        0 => 'raw-disk-image.xz',
        1 => 'img.xz',
      ),
    ),
    'application/x-raw-floppy-disk-image' =>
    array (
      'a' =>
      array (
        0 => 'application/x-fd-file',
      ),
      'desc' =>
      array (
        0 => 'Floppy disk image',
      ),
      'e' =>
      array (
        0 => 'fd',
        1 => 'qd',
      ),
    ),
    'application/x-research-info-systems' =>
    array (
      'e' =>
      array (
        0 => 'ris',
      ),
    ),
    'application/x-rfp-inary' =>
    array (
      'desc' =>
      array (
        0 => 'Inary RFP package',
      ),
      'e' =>
      array (
        0 => 'rfp.inary',
      ),
    ),
    'application/x-rpm' =>
    array (
      'a' =>
      array (
        0 => 'application/x-redhat-package-manager',
      ),
      'desc' =>
      array (
        0 => 'RPM package',
      ),
      'e' =>
      array (
        0 => 'rpm',
      ),
    ),
    'application/x-ruby' =>
    array (
      'a' =>
      array (
        0 => 'text/x-ruby',
      ),
      'desc' =>
      array (
        0 => 'Ruby script',
      ),
      'e' =>
      array (
        0 => 'rb',
      ),
    ),
    'application/x-rzip' =>
    array (
      'desc' =>
      array (
        0 => 'Rzip archive',
      ),
      'e' =>
      array (
        0 => 'rz',
      ),
    ),
    'application/x-rzip-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (rzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.rz',
        1 => 'trz',
      ),
    ),
    'application/x-sami' =>
    array (
      'desc' =>
      array (
        0 => 'SAMI subtitles',
        1 => 'SAMI: Synchronized Accessible Media Interchange',
      ),
      'e' =>
      array (
        0 => 'smi',
        1 => 'sami',
      ),
    ),
    'application/x-saturn-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Sega Saturn disc image',
      ),
      'e' =>
      array (
        0 => 'iso',
        1 => 'mdf',
      ),
    ),
    'application/x-sega-cd-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Sega CD disc image',
      ),
      'e' =>
      array (
        0 => 'iso',
        1 => 'mdf',
      ),
    ),
    'application/x-sega-pico-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Sega Pico ROM',
      ),
      'e' =>
      array (
        0 => 'md',
      ),
    ),
    'application/x-settlers-hok-map' =>
    array (
      'desc' =>
      array (
        0 => 'The Settlers: Heritage of Kings map',
      ),
      'e' =>
      array (
        0 => 's5x',
      ),
    ),
    'application/x-settlers-roae-map' =>
    array (
      'desc' =>
      array (
        0 => 'The Settlers: Rise of an Empire map',
      ),
      'e' =>
      array (
        0 => 's6map',
        1 => 's6xmap',
      ),
    ),
    'application/x-sg1000-rom' =>
    array (
      'desc' =>
      array (
        0 => 'SG-1000 ROM',
      ),
      'e' =>
      array (
        0 => 'sg',
      ),
    ),
    'application/x-sh' =>
    array (
      'e' =>
      array (
        0 => 'sh',
      ),
    ),
    'application/x-shar' =>
    array (
      'desc' =>
      array (
        0 => 'Shell archive',
      ),
      'e' =>
      array (
        0 => 'shar',
      ),
    ),
    'application/x-shared-library-la' =>
    array (
      'desc' =>
      array (
        0 => 'Libtool shared library',
      ),
      'e' =>
      array (
        0 => 'la',
      ),
    ),
    'application/x-sharedlib' =>
    array (
      'desc' =>
      array (
        0 => 'Shared library',
      ),
      'e' =>
      array (
        0 => 'so',
      ),
    ),
    'application/x-shorten' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-shorten',
      ),
      'desc' =>
      array (
        0 => 'Shorten audio',
      ),
      'e' =>
      array (
        0 => 'shn',
      ),
    ),
    'application/x-siag' =>
    array (
      'desc' =>
      array (
        0 => 'Siag spreadsheet',
      ),
      'e' =>
      array (
        0 => 'siag',
      ),
    ),
    'application/x-silverlight-app' =>
    array (
      'e' =>
      array (
        0 => 'xap',
      ),
    ),
    'application/x-slippi' =>
    array (
      'desc' =>
      array (
        0 => 'Slippi replay',
      ),
      'e' =>
      array (
        0 => 'slp',
      ),
    ),
    'application/x-slp' =>
    array (
      'desc' =>
      array (
        0 => 'Stampede package',
      ),
      'e' =>
      array (
        0 => 'slp',
      ),
    ),
    'application/x-sms-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Master System ROM',
      ),
      'e' =>
      array (
        0 => 'sms',
      ),
    ),
    'application/x-sony-bbeb' =>
    array (
      'desc' =>
      array (
        0 => 'BroadBand eBook',
      ),
      'e' =>
      array (
        0 => 'lrf',
      ),
    ),
    'application/x-source-rpm' =>
    array (
      'desc' =>
      array (
        0 => 'Source RPM package',
      ),
      'e' =>
      array (
        0 => 'src.rpm',
        1 => 'spm',
      ),
    ),
    'application/x-spectrum-d80' =>
    array (
      'desc' =>
      array (
        0 => 'Didaktik D40/D80 floppy disk image',
      ),
      'e' =>
      array (
        0 => 'd80',
        1 => 'd40',
      ),
    ),
    'application/x-spectrum-dsk' =>
    array (
      'desc' =>
      array (
        0 => 'Amstrad CPC/ZX Spectrum DSK floppy disk image',
      ),
      'e' =>
      array (
        0 => 'dsk',
      ),
    ),
    'application/x-spectrum-hdf' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum HDF hard disk image',
      ),
      'e' =>
      array (
        0 => 'hdf',
      ),
    ),
    'application/x-spectrum-mdr' =>
    array (
      'desc' =>
      array (
        0 => 'Sinclair Microdrive tape cartridge image',
      ),
      'e' =>
      array (
        0 => 'mdr',
      ),
    ),
    'application/x-spectrum-mgt' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum/SAM Coupé MGT floppy disk image',
        1 => 'MGT: Miles Gordon Technology',
      ),
      'e' =>
      array (
        0 => 'mgt',
      ),
    ),
    'application/x-spectrum-pzx' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum PZX tape archival image',
      ),
      'e' =>
      array (
        0 => 'pzx',
      ),
    ),
    'application/x-spectrum-rzx' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum RZX replay snapshot',
      ),
      'e' =>
      array (
        0 => 'rzx',
      ),
    ),
    'application/x-spectrum-slt' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum SLT multiload snapshot',
        1 => 'SLT: Super Level loader Trap',
      ),
      'e' =>
      array (
        0 => 'slt',
      ),
    ),
    'application/x-spectrum-sna' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum SNA snapshot',
      ),
      'e' =>
      array (
        0 => 'sna',
      ),
    ),
    'application/x-spectrum-szx' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum SZX snapshot',
      ),
      'e' =>
      array (
        0 => 'szx',
        1 => 'zx-state',
      ),
    ),
    'application/x-spectrum-tap' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum TAP tape image',
      ),
      'e' =>
      array (
        0 => 'tap',
      ),
    ),
    'application/x-spectrum-tzx' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum TZX tape image',
      ),
      'e' =>
      array (
        0 => 'tzx',
      ),
    ),
    'application/x-spectrum-z80' =>
    array (
      'desc' =>
      array (
        0 => 'ZX Spectrum Z80 snapshot',
      ),
      'e' =>
      array (
        0 => 'z80',
      ),
    ),
    'application/x-spss-por' =>
    array (
      'desc' =>
      array (
        0 => 'SPSS portable data file',
        1 => 'SPSS: Statistical Package for the Social Sciences',
      ),
      'e' =>
      array (
        0 => 'por',
      ),
    ),
    'application/x-spss-sav' =>
    array (
      'a' =>
      array (
        0 => 'application/x-spss-savefile',
      ),
      'desc' =>
      array (
        0 => 'SPSS data file',
        1 => 'SPSS: Statistical Package for the Social Sciences',
      ),
      'e' =>
      array (
        0 => 'sav',
        1 => 'zsav',
      ),
    ),
    'application/x-sql' =>
    array (
      'e' =>
      array (
        0 => 'sql',
      ),
    ),
    'application/x-sqlite2' =>
    array (
      'desc' =>
      array (
        0 => 'SQLite2 database',
      ),
      'e' =>
      array (
        0 => 'sqlite2',
        1 => 'sqlite',
      ),
    ),
    'application/x-starcalc' =>
    array (
      'desc' =>
      array (
        0 => 'StarCalc 3-4 spreadsheet',
      ),
      'e' =>
      array (
        0 => 'sdc',
      ),
    ),
    'application/x-starchart' =>
    array (
      'desc' =>
      array (
        0 => 'StarChart 3-4 chart',
      ),
      'e' =>
      array (
        0 => 'sds',
      ),
    ),
    'application/x-stardraw' =>
    array (
      'desc' =>
      array (
        0 => 'StarDraw 4 drawing',
      ),
      'e' =>
      array (
        0 => 'sda',
      ),
    ),
    'application/x-starimpress' =>
    array (
      'desc' =>
      array (
        0 => 'StarImpress 3-4 presentation',
      ),
      'e' =>
      array (
        0 => 'sdd',
      ),
    ),
    'application/x-starmail' =>
    array (
      'desc' =>
      array (
        0 => 'StarMail 4 email',
      ),
      'e' =>
      array (
        0 => 'smd',
      ),
    ),
    'application/x-starmath' =>
    array (
      'desc' =>
      array (
        0 => 'StarMath 3-4 formula',
      ),
      'e' =>
      array (
        0 => 'smf',
      ),
    ),
    'application/x-starwriter' =>
    array (
      'desc' =>
      array (
        0 => 'StarWriter 3-4 document',
      ),
      'e' =>
      array (
        0 => 'sdw',
        1 => 'vor',
      ),
    ),
    'application/x-starwriter-global' =>
    array (
      'desc' =>
      array (
        0 => 'StarWriter 4 master document',
      ),
      'e' =>
      array (
        0 => 'sgl',
      ),
    ),
    'application/x-stuffit' =>
    array (
      'a' =>
      array (
        0 => 'application/stuffit',
        1 => 'application/x-sit',
      ),
      'desc' =>
      array (
        0 => 'StuffIt archive',
      ),
      'e' =>
      array (
        0 => 'sit',
      ),
    ),
    'application/x-stuffitx' =>
    array (
      'a' =>
      array (
        0 => 'application/x-sitx',
      ),
      'desc' =>
      array (
        0 => 'StuffIt X archive',
      ),
      'e' =>
      array (
        0 => 'sitx',
      ),
    ),
    'application/x-sublime-package' =>
    array (
      'desc' =>
      array (
        0 => 'Sublime Text package',
      ),
      'e' =>
      array (
        0 => 'sublime-package',
      ),
    ),
    'application/x-sublime-project' =>
    array (
      'desc' =>
      array (
        0 => 'Sublime Text project',
      ),
      'e' =>
      array (
        0 => 'sublime-project',
      ),
    ),
    'application/x-sublime-workspace' =>
    array (
      'desc' =>
      array (
        0 => 'Sublime Text workspace',
      ),
      'e' =>
      array (
        0 => 'sublime-workspace',
      ),
    ),
    'application/x-subrip' =>
    array (
      'a' =>
      array (
        0 => 'application/x-srt',
      ),
      'desc' =>
      array (
        0 => 'SubRip subtitles',
      ),
      'e' =>
      array (
        0 => 'srt',
      ),
    ),
    'application/x-sv4cpio' =>
    array (
      'desc' =>
      array (
        0 => 'SV4 CPIO archive',
      ),
      'e' =>
      array (
        0 => 'sv4cpio',
        1 => 'cpio',
      ),
    ),
    'application/x-sv4crc' =>
    array (
      'desc' =>
      array (
        0 => 'SV4 CPIO archive (with CRC)',
      ),
      'e' =>
      array (
        0 => 'sv4crc',
        1 => 'cpio',
      ),
    ),
    'application/x-sylk' =>
    array (
      'a' =>
      array (
        0 => 'text/spreadsheet',
      ),
      'desc' =>
      array (
        0 => 'Spreadsheet interchange document',
      ),
      'e' =>
      array (
        0 => 'sylk',
        1 => 'slk',
      ),
    ),
    'application/x-t3vm-image' =>
    array (
      'e' =>
      array (
        0 => 't3',
      ),
    ),
    'application/x-t602' =>
    array (
      'desc' =>
      array (
        0 => 'T602 document',
      ),
      'e' =>
      array (
        0 => '602',
      ),
    ),
    'application/x-tads' =>
    array (
      'e' =>
      array (
        0 => 'gam',
      ),
    ),
    'application/x-tar' =>
    array (
      'a' =>
      array (
        0 => 'application/x-gtar',
      ),
      'desc' =>
      array (
        0 => 'Tar archive',
      ),
      'e' =>
      array (
        0 => 'tar',
        1 => 'gtar',
        2 => 'gem',
      ),
    ),
    'application/x-tarz' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.z',
        1 => 'taz',
      ),
    ),
    'application/x-tcl' =>
    array (
      'e' =>
      array (
        0 => 'tcl',
      ),
    ),
    'application/x-tex-gf' =>
    array (
      'desc' =>
      array (
        0 => 'Generic font file',
      ),
      'e' =>
      array (
        0 => 'gf',
      ),
    ),
    'application/x-tex-pk' =>
    array (
      'desc' =>
      array (
        0 => 'Packed font file',
      ),
      'e' =>
      array (
        0 => 'pk',
      ),
    ),
    'application/x-tex-tfm' =>
    array (
      'e' =>
      array (
        0 => 'tfm',
      ),
    ),
    'application/x-texinfo' =>
    array (
      'e' =>
      array (
        0 => 'texinfo',
        1 => 'texi',
      ),
    ),
    'application/x-tgif' =>
    array (
      'desc' =>
      array (
        0 => 'TGIF document',
      ),
      'e' =>
      array (
        0 => 'obj',
      ),
    ),
    'application/x-theme' =>
    array (
      'desc' =>
      array (
        0 => 'Theme',
      ),
      'e' =>
      array (
        0 => 'theme',
      ),
    ),
    'application/x-thomson-cartridge-memo7' =>
    array (
      'desc' =>
      array (
        0 => 'Thomson Mémo7 cartridge',
      ),
      'e' =>
      array (
        0 => 'm7',
      ),
    ),
    'application/x-thomson-cassette' =>
    array (
      'desc' =>
      array (
        0 => 'Thomson cassette',
      ),
      'e' =>
      array (
        0 => 'k7',
      ),
    ),
    'application/x-thomson-sap-image' =>
    array (
      'a' =>
      array (
        0 => 'application/x-sap-file',
      ),
      'desc' =>
      array (
        0 => 'SAP Thomson floppy disk image',
        1 => 'SAP: Système d\'Archivage Pukall',
      ),
      'e' =>
      array (
        0 => 'sap',
      ),
    ),
    'application/x-tic80-item' =>
    array (
      'desc' =>
      array (
        0 => 'TIC-80 cartridge',
        1 => 'TIC: TIny Computer',
      ),
      'e' =>
      array (
        0 => 'tic',
      ),
    ),
    'application/x-tiled-tmx' =>
    array (
      'desc' =>
      array (
        0 => 'Tiled map files',
      ),
      'e' =>
      array (
        0 => 'tmx',
      ),
    ),
    'application/x-tiled-tsx' =>
    array (
      'desc' =>
      array (
        0 => 'Tiled tileset files',
      ),
      'e' =>
      array (
        0 => 'tsx',
      ),
    ),
    'application/x-toutdoux' =>
    array (
      'desc' =>
      array (
        0 => 'ToutDoux document',
      ),
      'e' =>
      array (
        0 => 'td',
      ),
    ),
    'application/x-trash' =>
    array (
      'desc' =>
      array (
        0 => 'Backup file',
      ),
      'e' =>
      array (
        0 => 'bak',
        1 => 'old',
        2 => 'sik',
      ),
    ),
    'application/x-troff-man' =>
    array (
      'desc' =>
      array (
        0 => 'Manual page',
      ),
      'e' =>
      array (
        0 => 'man',
      ),
    ),
    'application/x-tzo' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (LZO-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.lzo',
        1 => 'tzo',
      ),
    ),
    'application/x-ufraw' =>
    array (
      'desc' =>
      array (
        0 => 'UFRaw ID image',
        1 => 'UFRaw: Unidentified Flying Raw',
      ),
      'e' =>
      array (
        0 => 'ufraw',
      ),
    ),
    'application/x-ustar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (POSIX-compliant)',
      ),
      'e' =>
      array (
        0 => 'ustar',
      ),
    ),
    'application/x-vdi-disk' =>
    array (
      'a' =>
      array (
        0 => 'application/x-virtualbox-vdi',
      ),
      'desc' =>
      array (
        0 => 'VDI disk image',
        1 => 'VDI: Virtual Disk Image',
      ),
      'e' =>
      array (
        0 => 'vdi',
      ),
    ),
    'application/x-vhd-disk' =>
    array (
      'a' =>
      array (
        0 => 'application/x-virtualbox-vhd',
      ),
      'desc' =>
      array (
        0 => 'VHD disk image',
        1 => 'VHD: Virtual Hard Disk',
      ),
      'e' =>
      array (
        0 => 'vhd',
        1 => 'vpc',
      ),
    ),
    'application/x-vhdx-disk' =>
    array (
      'a' =>
      array (
        0 => 'application/x-virtualbox-vhdx',
      ),
      'desc' =>
      array (
        0 => 'VHDX disk image',
        1 => 'VHDX: Virtual Hard Disk v2',
      ),
      'e' =>
      array (
        0 => 'vhdx',
      ),
    ),
    'application/x-virtual-boy-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Virtual Boy ROM',
      ),
      'e' =>
      array (
        0 => 'vb',
      ),
    ),
    'application/x-vmdk-disk' =>
    array (
      'a' =>
      array (
        0 => 'application/x-virtualbox-vmdk',
      ),
      'desc' =>
      array (
        0 => 'VMDK disk image',
        1 => 'VMDK: Virtual Machine Disk',
      ),
      'e' =>
      array (
        0 => 'vmdk',
      ),
    ),
    'application/x-vnd.corel.zcf.draw.document+zip' =>
    array (
      'desc' =>
      array (
        0 => 'Corel Draw 14.0+ drawing',
      ),
      'e' =>
      array (
        0 => 'cdr',
      ),
    ),
    'application/x-wais-source' =>
    array (
      'desc' =>
      array (
        0 => 'WAIS source code',
      ),
      'e' =>
      array (
        0 => 'src',
      ),
    ),
    'application/x-wii-rom' =>
    array (
      'a' =>
      array (
        0 => 'application/x-wii-iso-image',
        1 => 'application/x-wbfs',
        2 => 'application/x-wia',
      ),
      'desc' =>
      array (
        0 => 'Wii disc image',
      ),
      'e' =>
      array (
        0 => 'rvz',
        1 => 'wia',
        2 => 'iso',
      ),
    ),
    'application/x-wii-wad' =>
    array (
      'desc' =>
      array (
        0 => 'WiiWare bundle',
      ),
      'e' =>
      array (
        0 => 'wad',
      ),
    ),
    'application/x-windows-themepack' =>
    array (
      'desc' =>
      array (
        0 => 'Microsoft Windows theme pack',
      ),
      'e' =>
      array (
        0 => 'themepack',
      ),
    ),
    'application/x-wonderswan-color-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Bandai WonderSwan Color ROM',
      ),
      'e' =>
      array (
        0 => 'wsc',
      ),
    ),
    'application/x-wonderswan-rom' =>
    array (
      'desc' =>
      array (
        0 => 'Bandai WonderSwan ROM',
      ),
      'e' =>
      array (
        0 => 'ws',
      ),
    ),
    'application/x-wpg' =>
    array (
      'desc' =>
      array (
        0 => 'WordPerfect/Drawperfect image',
      ),
      'e' =>
      array (
        0 => 'wpg',
      ),
    ),
    'application/x-wwf' =>
    array (
      'a' =>
      array (
        0 => 'application/wwf',
      ),
      'desc' =>
      array (
        0 => 'WWF document',
      ),
      'e' =>
      array (
        0 => 'wwf',
      ),
    ),
    'application/x-x509-ca-cert' =>
    array (
      'desc' =>
      array (
        0 => 'X.509 CA certificate',
        1 => 'CA: Certificate Authority',
      ),
      'e' =>
      array (
        0 => 'der',
        1 => 'crt',
        2 => 'cer',
        3 => 'cert',
        4 => 'pem',
      ),
    ),
    'application/x-xar' =>
    array (
      'desc' =>
      array (
        0 => 'XAR archive',
        1 => 'XAR: eXtensible ARchive',
      ),
      'e' =>
      array (
        0 => 'xar',
        1 => 'pkg',
      ),
    ),
    'application/x-xbel' =>
    array (
      'desc' =>
      array (
        0 => 'XBEL bookmarks',
        1 => 'XBEL: XML Bookmark Exchange Language',
      ),
      'e' =>
      array (
        0 => 'xbel',
      ),
    ),
    'application/x-xdxf+xml' =>
    array (
      'desc' =>
      array (
        0 => 'XDXF dictionary',
        1 => 'XDXF: XML Dictionary eXchange Format',
      ),
      'e' =>
      array (
        0 => 'xdxf',
      ),
    ),
    'application/x-xfig' =>
    array (
      'e' =>
      array (
        0 => 'fig',
      ),
    ),
    'application/x-xliff+xml' =>
    array (
      'e' =>
      array (
        0 => 'xlf',
      ),
    ),
    'application/x-xpinstall' =>
    array (
      'desc' =>
      array (
        0 => 'XPInstall installer module',
      ),
      'e' =>
      array (
        0 => 'xpi',
      ),
    ),
    'application/x-xz' =>
    array (
      'desc' =>
      array (
        0 => 'XZ archive',
      ),
      'e' =>
      array (
        0 => 'xz',
      ),
    ),
    'application/x-xz-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (XZ-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.xz',
        1 => 'txz',
      ),
    ),
    'application/x-xzpdf' =>
    array (
      'desc' =>
      array (
        0 => 'PDF document (XZ-compressed)',
      ),
      'e' =>
      array (
        0 => 'pdf.xz',
      ),
    ),
    'application/x-zip-compressed-fb2' =>
    array (
      'desc' =>
      array (
        0 => 'Compressed FictionBook document',
      ),
      'e' =>
      array (
        0 => 'fb2.zip',
      ),
    ),
    'application/x-zmachine' =>
    array (
      'e' =>
      array (
        0 => 'z1',
        1 => 'z2',
        2 => 'z3',
        3 => 'z4',
        4 => 'z5',
        5 => 'z6',
        6 => 'z7',
        7 => 'z8',
      ),
    ),
    'application/x-zoo' =>
    array (
      'desc' =>
      array (
        0 => 'Zoo archive',
      ),
      'e' =>
      array (
        0 => 'zoo',
      ),
    ),
    'application/x-zpaq' =>
    array (
      'desc' =>
      array (
        0 => 'Zpaq Archive',
      ),
      'e' =>
      array (
        0 => 'zpaq',
      ),
    ),
    'application/x-zstd-compressed-tar' =>
    array (
      'desc' =>
      array (
        0 => 'Tar archive (Zstandard-compressed)',
      ),
      'e' =>
      array (
        0 => 'tar.zst',
        1 => 'tzst',
      ),
    ),
    'application/x.sf3-archive' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Archive',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'ar.sf3',
        1 => 'sf3',
      ),
    ),
    'application/x.sf3-log' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Log File',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'log.sf3',
        1 => 'sf3',
      ),
    ),
    'application/x.sf3-table' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Table',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'tab.sf3',
        1 => 'sf3',
      ),
    ),
    'application/x.sf3-text' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Rich Text',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'txt.sf3',
        1 => 'sf3',
      ),
    ),
    'application/xaml+xml' =>
    array (
      'e' =>
      array (
        0 => 'xaml',
      ),
    ),
    'application/xcap-diff+xml' =>
    array (
      'e' =>
      array (
        0 => 'xdf',
      ),
    ),
    'application/xenc+xml' =>
    array (
      'e' =>
      array (
        0 => 'xenc',
      ),
    ),
    'application/xhtml+xml' =>
    array (
      'desc' =>
      array (
        0 => 'XHTML page',
        1 => 'XHTML: Extensible HyperText Markup Language',
      ),
      'e' =>
      array (
        0 => 'xhtml',
        1 => 'xht',
        2 => 'html',
        3 => 'htm',
      ),
    ),
    'application/xliff+xml' =>
    array (
      'a' =>
      array (
        0 => 'application/x-xliff',
      ),
      'desc' =>
      array (
        0 => 'XLIFF translation file',
        1 => 'XLIFF: XML Localization Interchange File Format',
      ),
      'e' =>
      array (
        0 => 'xlf',
        1 => 'xliff',
      ),
    ),
    'application/xml' =>
    array (
      'a' =>
      array (
        0 => 'text/xml',
      ),
      'desc' =>
      array (
        0 => 'XML document',
        1 => 'XML: eXtensible Markup Language',
      ),
      'e' =>
      array (
        0 => 'xml',
        1 => 'xsl',
        2 => 'xbl',
        3 => 'xsd',
        4 => 'rng',
        5 => 'sublime-snippet',
      ),
    ),
    'application/xml-dtd' =>
    array (
      'a' =>
      array (
        0 => 'text/x-dtd',
      ),
      'desc' =>
      array (
        0 => 'DTD file',
        1 => 'DTD: Document Type Definition',
      ),
      'e' =>
      array (
        0 => 'dtd',
      ),
    ),
    'application/xml-external-parsed-entity' =>
    array (
      'a' =>
      array (
        0 => 'text/xml-external-parsed-entity',
      ),
      'desc' =>
      array (
        0 => 'XML entities document',
        1 => 'XML: eXtensible Markup Language',
      ),
      'e' =>
      array (
        0 => 'ent',
      ),
    ),
    'application/xop+xml' =>
    array (
      'e' =>
      array (
        0 => 'xop',
      ),
    ),
    'application/xproc+xml' =>
    array (
      'e' =>
      array (
        0 => 'xpl',
      ),
    ),
    'application/xslt+xml' =>
    array (
      'desc' =>
      array (
        0 => 'XSLT stylesheet',
        1 => 'XSLT: eXtensible Stylesheet Language Transformation',
      ),
      'e' =>
      array (
        0 => 'xslt',
        1 => 'xsl',
      ),
    ),
    'application/xspf+xml' =>
    array (
      'a' =>
      array (
        0 => 'application/x-xspf+xml',
      ),
      'desc' =>
      array (
        0 => 'XSPF playlist',
        1 => 'XSPF: XML Shareable Playlist Format',
      ),
      'e' =>
      array (
        0 => 'xspf',
      ),
    ),
    'application/xv+xml' =>
    array (
      'e' =>
      array (
        0 => 'mxml',
        1 => 'xhvml',
        2 => 'xvml',
        3 => 'xvm',
      ),
    ),
    'application/yaml' =>
    array (
      'a' =>
      array (
        0 => 'application/x-yaml',
        1 => 'text/yaml',
        2 => 'text/x-yaml',
      ),
      'desc' =>
      array (
        0 => 'YAML document',
        1 => 'YAML: YAML Ain\'t Markup Language',
      ),
      'e' =>
      array (
        0 => 'yaml',
        1 => 'yml',
        2 => 'sublime-syntax',
      ),
    ),
    'application/yang' =>
    array (
      'e' =>
      array (
        0 => 'yang',
      ),
    ),
    'application/yin+xml' =>
    array (
      'e' =>
      array (
        0 => 'yin',
      ),
    ),
    'application/zip' =>
    array (
      'a' =>
      array (
        0 => 'application/x-zip-compressed',
        1 => 'application/x-zip',
      ),
      'desc' =>
      array (
        0 => 'Zip archive',
      ),
      'e' =>
      array (
        0 => 'zip',
        1 => 'zipx',
      ),
    ),
    'application/zlib' =>
    array (
      'desc' =>
      array (
        0 => 'Zlib archive',
      ),
      'e' =>
      array (
        0 => 'zz',
      ),
    ),
    'application/zstd' =>
    array (
      'desc' =>
      array (
        0 => 'Zstandard archive',
      ),
      'e' =>
      array (
        0 => 'zst',
      ),
    ),
    'audio/aac' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-aac',
      ),
      'desc' =>
      array (
        0 => 'AAC audio',
        1 => 'AAC: Advanced Audio Coding',
      ),
      'e' =>
      array (
        0 => 'aac',
        1 => 'adts',
        2 => 'ass',
      ),
    ),
    'audio/ac3' =>
    array (
      'desc' =>
      array (
        0 => 'Dolby Digital audio',
      ),
      'e' =>
      array (
        0 => 'ac3',
      ),
    ),
    'audio/adpcm' =>
    array (
      'e' =>
      array (
        0 => 'adp',
      ),
    ),
    'audio/amr' =>
    array (
      'a' =>
      array (
        0 => 'audio/amr-encrypted',
      ),
      'desc' =>
      array (
        0 => 'AMR audio',
        1 => 'AMR: Adaptive Multi-Rate',
      ),
      'e' =>
      array (
        0 => 'amr',
      ),
    ),
    'audio/amr-wb' =>
    array (
      'a' =>
      array (
        0 => 'audio/amr-wb-encrypted',
      ),
      'desc' =>
      array (
        0 => 'AMR-WB audio',
        1 => 'AMR-WB: Adaptive Multi-Rate Wideband',
      ),
      'e' =>
      array (
        0 => 'awb',
      ),
    ),
    'audio/annodex' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-annodex',
      ),
      'desc' =>
      array (
        0 => 'Annodex audio',
      ),
      'e' =>
      array (
        0 => 'axa',
      ),
    ),
    'audio/basic' =>
    array (
      'desc' =>
      array (
        0 => 'ULAW (Sun) audio',
      ),
      'e' =>
      array (
        0 => 'au',
        1 => 'snd',
      ),
    ),
    'audio/flac' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-flac',
      ),
      'desc' =>
      array (
        0 => 'FLAC audio',
        1 => 'FLAC: Free Lossless Audio Codec',
      ),
      'e' =>
      array (
        0 => 'flac',
      ),
    ),
    'audio/matroska' =>
    array (
      'desc' =>
      array (
        0 => 'Matroska audio',
      ),
      'e' =>
      array (
        0 => 'mka',
      ),
    ),
    'audio/midi' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-midi',
      ),
      'desc' =>
      array (
        0 => 'MIDI audio',
        1 => 'MIDI: Musical Instrument Digital Interface',
      ),
      'e' =>
      array (
        0 => 'mid',
        1 => 'midi',
        2 => 'kar',
        3 => 'rmi',
      ),
    ),
    'audio/mobile-xmf' =>
    array (
      'a' =>
      array (
        0 => 'audio/vnd.nokia.mobile-xmf',
      ),
      'desc' =>
      array (
        0 => 'Mobile XMF audio',
        1 => 'XMF: eXtensible Music Format',
      ),
      'e' =>
      array (
        0 => 'mxmf',
      ),
    ),
    'audio/mp2' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-mp2',
      ),
      'desc' =>
      array (
        0 => 'MP2 audio',
      ),
      'e' =>
      array (
        0 => 'mp2',
      ),
    ),
    'audio/mp4' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-m4a',
        1 => 'audio/m4a',
      ),
      'desc' =>
      array (
        0 => 'MPEG-4 audio',
      ),
      'e' =>
      array (
        0 => 'm4a',
        1 => 'mp4a',
        2 => 'f4a',
      ),
    ),
    'audio/mpeg' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-mp3',
        1 => 'audio/x-mpg',
        2 => 'audio/x-mpeg',
        3 => 'audio/mp3',
      ),
      'desc' =>
      array (
        0 => 'MP3 audio',
      ),
      'e' =>
      array (
        0 => 'mpga',
        1 => 'mp2',
        2 => 'mp2a',
        3 => 'mp3',
        4 => 'm2a',
        5 => 'm3a',
      ),
    ),
    'audio/ogg' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-ogg',
      ),
      'desc' =>
      array (
        0 => 'Ogg audio',
      ),
      'e' =>
      array (
        0 => 'oga',
        1 => 'ogg',
        2 => 'spx',
        3 => 'opus',
      ),
    ),
    'audio/prs.sid' =>
    array (
      'desc' =>
      array (
        0 => 'Commodore 64 audio',
      ),
      'e' =>
      array (
        0 => 'sid',
        1 => 'psid',
      ),
    ),
    'audio/s3m' =>
    array (
      'e' =>
      array (
        0 => 's3m',
      ),
    ),
    'audio/silk' =>
    array (
      'e' =>
      array (
        0 => 'sil',
      ),
    ),
    'audio/soundfont' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-soundfont',
        1 => 'audio/x-sf2',
        2 => 'application/x-sf2',
      ),
      'desc' =>
      array (
        0 => 'SoundFont 2 audio',
      ),
      'e' =>
      array (
        0 => 'sf2',
      ),
    ),
    'audio/usac' =>
    array (
      'desc' =>
      array (
        0 => 'USAC audio',
        1 => 'USAC: Unified Speech and Audio Coding',
      ),
      'e' =>
      array (
        0 => 'loas',
        1 => 'xhe',
      ),
    ),
    'audio/vnd.audible.aax' =>
    array (
      'desc' =>
      array (
        0 => 'Audible Enhanced audio',
      ),
      'e' =>
      array (
        0 => 'aax',
      ),
    ),
    'audio/vnd.audible.aaxc' =>
    array (
      'desc' =>
      array (
        0 => 'Audible Enhanced audio',
      ),
      'e' =>
      array (
        0 => 'aaxc',
      ),
    ),
    'audio/vnd.dece.audio' =>
    array (
      'e' =>
      array (
        0 => 'uva',
        1 => 'uvva',
      ),
    ),
    'audio/vnd.digital-winds' =>
    array (
      'e' =>
      array (
        0 => 'eol',
      ),
    ),
    'audio/vnd.dra' =>
    array (
      'e' =>
      array (
        0 => 'dra',
      ),
    ),
    'audio/vnd.dts' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-dts',
      ),
      'desc' =>
      array (
        0 => 'DTS audio',
        1 => 'DTS: Digital Theater Systems',
      ),
      'e' =>
      array (
        0 => 'dts',
      ),
    ),
    'audio/vnd.dts.hd' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-dtshd',
      ),
      'desc' =>
      array (
        0 => 'DTS-HD audio',
        1 => 'DTS-HD: Digital Theater Systems High Definition',
      ),
      'e' =>
      array (
        0 => 'dtshd',
      ),
    ),
    'audio/vnd.lucent.voice' =>
    array (
      'e' =>
      array (
        0 => 'lvp',
      ),
    ),
    'audio/vnd.ms-playready.media.pya' =>
    array (
      'e' =>
      array (
        0 => 'pya',
      ),
    ),
    'audio/vnd.nuera.ecelp4800' =>
    array (
      'e' =>
      array (
        0 => 'ecelp4800',
      ),
    ),
    'audio/vnd.nuera.ecelp7470' =>
    array (
      'e' =>
      array (
        0 => 'ecelp7470',
      ),
    ),
    'audio/vnd.nuera.ecelp9600' =>
    array (
      'e' =>
      array (
        0 => 'ecelp9600',
      ),
    ),
    'audio/vnd.rip' =>
    array (
      'e' =>
      array (
        0 => 'rip',
      ),
    ),
    'audio/vnd.rn-realaudio' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-pn-realaudio',
        1 => 'audio/vnd.m-realaudio',
      ),
      'desc' =>
      array (
        0 => 'RealAudio document',
      ),
      'e' =>
      array (
        0 => 'ra',
        1 => 'rax',
      ),
    ),
    'audio/vnd.wave' =>
    array (
      'a' =>
      array (
        0 => 'audio/wav',
        1 => 'audio/x-wav',
      ),
      'desc' =>
      array (
        0 => 'WAV audio',
      ),
      'e' =>
      array (
        0 => 'wav',
      ),
    ),
    'audio/vorbis' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-vorbis+ogg',
        1 => 'audio/x-vorbis',
      ),
      'desc' =>
      array (
        0 => 'Ogg Vorbis audio',
      ),
      'e' =>
      array (
        0 => 'oga',
        1 => 'ogg',
      ),
    ),
    'audio/webm' =>
    array (
      'e' =>
      array (
        0 => 'weba',
      ),
    ),
    'audio/x-669' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-669-mod',
      ),
      'desc' =>
      array (
        0 => 'Composer 669 audio',
      ),
      'e' =>
      array (
        0 => '669',
        1 => 'uni',
      ),
    ),
    'audio/x-aifc' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-aiffc',
      ),
      'desc' =>
      array (
        0 => 'AIFC audio',
        1 => 'AIFC: Audio Interchange File format Compressed',
      ),
      'e' =>
      array (
        0 => 'aifc',
        1 => 'aiffc',
      ),
    ),
    'audio/x-aiff' =>
    array (
      'desc' =>
      array (
        0 => 'AIFF/Amiga/Mac audio',
        1 => 'AIFF: Audio Interchange File Format',
      ),
      'e' =>
      array (
        0 => 'aif',
        1 => 'aiff',
        2 => 'aifc',
      ),
    ),
    'audio/x-amzxml' =>
    array (
      'desc' =>
      array (
        0 => 'AmazonMP3 download file',
      ),
      'e' =>
      array (
        0 => 'amz',
      ),
    ),
    'audio/x-ape' =>
    array (
      'desc' =>
      array (
        0 => 'Monkey\'s audio',
      ),
      'e' =>
      array (
        0 => 'ape',
      ),
    ),
    'audio/x-caf' =>
    array (
      'e' =>
      array (
        0 => 'caf',
      ),
    ),
    'audio/x-dff' =>
    array (
      'a' =>
      array (
        0 => 'audio/dff',
      ),
      'desc' =>
      array (
        0 => 'DSDIFF audio',
        1 => 'DSDIFF: Direct Stream Digital Interchange File Format',
      ),
      'e' =>
      array (
        0 => 'dff',
      ),
    ),
    'audio/x-dsf' =>
    array (
      'a' =>
      array (
        0 => 'audio/dsf',
        1 => 'audio/x-dsd',
        2 => 'audio/dsd',
      ),
      'desc' =>
      array (
        0 => 'DSF audio',
        1 => 'DSF: Direct stream digital Stream File',
      ),
      'e' =>
      array (
        0 => 'dsf',
      ),
    ),
    'audio/x-dsp' =>
    array (
      'desc' =>
      array (
        0 => 'Dynamic Studio module audio',
      ),
      'e' =>
      array (
        0 => 'dsm',
        1 => 'dsp',
      ),
    ),
    'audio/x-flac+ogg' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-oggflac',
      ),
      'desc' =>
      array (
        0 => 'Ogg FLAC audio',
      ),
      'e' =>
      array (
        0 => 'oga',
        1 => 'ogg',
      ),
    ),
    'audio/x-gsm' =>
    array (
      'desc' =>
      array (
        0 => 'GSM 06.10 audio',
        1 => 'GSM: Global System for Mobile communications',
      ),
      'e' =>
      array (
        0 => 'gsm',
      ),
    ),
    'audio/x-iriver-pla' =>
    array (
      'desc' =>
      array (
        0 => 'iRiver playlist',
      ),
      'e' =>
      array (
        0 => 'pla',
      ),
    ),
    'audio/x-it' =>
    array (
      'desc' =>
      array (
        0 => 'Impulse Tracker audio',
      ),
      'e' =>
      array (
        0 => 'it',
      ),
    ),
    'audio/x-m4b' =>
    array (
      'desc' =>
      array (
        0 => 'MPEG-4 audio book',
      ),
      'e' =>
      array (
        0 => 'm4b',
        1 => 'f4b',
      ),
    ),
    'audio/x-m4r' =>
    array (
      'desc' =>
      array (
        0 => 'MPEG-4 ringtone',
      ),
      'e' =>
      array (
        0 => 'm4r',
      ),
    ),
    'audio/x-matroska' =>
    array (
      'e' =>
      array (
        0 => 'mka',
      ),
    ),
    'audio/x-med' =>
    array (
      'desc' =>
      array (
        0 => 'OctaMED audio',
      ),
      'e' =>
      array (
        0 => 'med',
      ),
    ),
    'audio/x-minipsf' =>
    array (
      'desc' =>
      array (
        0 => 'MiniPSF audio',
        1 => 'MiniPSF: Miniature Portable Sound Format',
      ),
      'e' =>
      array (
        0 => 'minipsf',
      ),
    ),
    'audio/x-mo3' =>
    array (
      'desc' =>
      array (
        0 => 'Compressed Tracker audio',
      ),
      'e' =>
      array (
        0 => 'mo3',
      ),
    ),
    'audio/x-mod' =>
    array (
      'desc' =>
      array (
        0 => 'Amiga SoundTracker audio',
      ),
      'e' =>
      array (
        0 => 'mod',
        1 => 'm15',
        2 => 'stk',
        3 => 'nst',
        4 => 'fst',
      ),
    ),
    'audio/x-mpegurl' =>
    array (
      'a' =>
      array (
        0 => 'audio/mpegurl',
        1 => 'application/m3u',
        2 => 'audio/x-mp3-playlist',
        3 => 'audio/m3u',
        4 => 'audio/x-m3u',
      ),
      'desc' =>
      array (
        0 => 'Media playlist',
      ),
      'e' =>
      array (
        0 => 'm3u',
        1 => 'm3u8',
        2 => 'vlc',
      ),
    ),
    'audio/x-ms-wax' =>
    array (
      'a' =>
      array (
        0 => 'video/x-ms-wax',
      ),
      'desc' =>
      array (
        0 => 'Microsoft WAX playlist',
      ),
      'e' =>
      array (
        0 => 'wax',
      ),
    ),
    'audio/x-ms-wma' =>
    array (
      'a' =>
      array (
        0 => 'audio/wma',
      ),
      'desc' =>
      array (
        0 => 'Windows Media audio',
      ),
      'e' =>
      array (
        0 => 'wma',
      ),
    ),
    'audio/x-mtm' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-multitrack',
      ),
      'desc' =>
      array (
        0 => 'MultiTracker audio',
      ),
      'e' =>
      array (
        0 => 'mtm',
      ),
    ),
    'audio/x-musepack' =>
    array (
      'desc' =>
      array (
        0 => 'Musepack audio',
      ),
      'e' =>
      array (
        0 => 'mpc',
        1 => 'mpp',
        2 => 'mp+',
      ),
    ),
    'audio/x-opus+ogg' =>
    array (
      'desc' =>
      array (
        0 => 'Opus audio',
      ),
      'e' =>
      array (
        0 => 'opus',
      ),
    ),
    'audio/x-pn-audibleaudio' =>
    array (
      'a' =>
      array (
        0 => 'audio/vnd.audible',
      ),
      'desc' =>
      array (
        0 => 'Audible.Com audio',
      ),
      'e' =>
      array (
        0 => 'aa',
      ),
    ),
    'audio/x-pn-realaudio-plugin' =>
    array (
      'e' =>
      array (
        0 => 'rmp',
      ),
    ),
    'audio/x-psf' =>
    array (
      'desc' =>
      array (
        0 => 'PSF audio',
        1 => 'PSF: Portable Sound Format',
      ),
      'e' =>
      array (
        0 => 'psf',
      ),
    ),
    'audio/x-psflib' =>
    array (
      'desc' =>
      array (
        0 => 'PSFlib audio library',
        1 => 'PSFlib: Portable Sound Format Library',
      ),
      'e' =>
      array (
        0 => 'psflib',
      ),
    ),
    'audio/x-s3m' =>
    array (
      'desc' =>
      array (
        0 => 'Scream Tracker 3 audio',
      ),
      'e' =>
      array (
        0 => 's3m',
      ),
    ),
    'audio/x-scpls' =>
    array (
      'a' =>
      array (
        0 => 'application/pls',
        1 => 'audio/scpls',
      ),
      'desc' =>
      array (
        0 => 'MP3 ShoutCast playlist',
      ),
      'e' =>
      array (
        0 => 'pls',
      ),
    ),
    'audio/x-sf1' =>
    array (
      'desc' =>
      array (
        0 => 'SoundFont 1 audio',
      ),
      'e' =>
      array (
        0 => 'sbk',
      ),
    ),
    'audio/x-sf3' =>
    array (
      'a' =>
      array (
        0 => 'application/x-sf3',
      ),
      'desc' =>
      array (
        0 => 'SoundFont 3 audio',
      ),
      'e' =>
      array (
        0 => 'sf3',
      ),
    ),
    'audio/x-speex' =>
    array (
      'desc' =>
      array (
        0 => 'Speex audio',
      ),
      'e' =>
      array (
        0 => 'spx',
      ),
    ),
    'audio/x-speex+ogg' =>
    array (
      'desc' =>
      array (
        0 => 'Ogg Speex audio',
      ),
      'e' =>
      array (
        0 => 'oga',
        1 => 'ogg',
        2 => 'spx',
      ),
    ),
    'audio/x-stm' =>
    array (
      'desc' =>
      array (
        0 => 'Scream Tracker audio',
      ),
      'e' =>
      array (
        0 => 'stm',
      ),
    ),
    'audio/x-tak' =>
    array (
      'desc' =>
      array (
        0 => 'TAK audio',
        1 => 'TAK: Tom\'s lossless Audio Kompressor',
      ),
      'e' =>
      array (
        0 => 'tak',
      ),
    ),
    'audio/x-tta' =>
    array (
      'a' =>
      array (
        0 => 'audio/tta',
      ),
      'desc' =>
      array (
        0 => 'TrueAudio audio',
      ),
      'e' =>
      array (
        0 => 'tta',
      ),
    ),
    'audio/x-ult' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-multimate-mod',
      ),
      'desc' =>
      array (
        0 => 'UltraTracker audio',
      ),
      'e' =>
      array (
        0 => 'ult',
      ),
    ),
    'audio/x-voc' =>
    array (
      'desc' =>
      array (
        0 => 'VOC audio',
      ),
      'e' =>
      array (
        0 => 'voc',
      ),
    ),
    'audio/x-wavpack' =>
    array (
      'desc' =>
      array (
        0 => 'WavPack audio',
      ),
      'e' =>
      array (
        0 => 'wv',
        1 => 'wvp',
      ),
    ),
    'audio/x-wavpack-correction' =>
    array (
      'desc' =>
      array (
        0 => 'WavPack audio correction file',
      ),
      'e' =>
      array (
        0 => 'wvc',
      ),
    ),
    'audio/x-xi' =>
    array (
      'desc' =>
      array (
        0 => 'FastTracker II instrument',
      ),
      'e' =>
      array (
        0 => 'xi',
      ),
    ),
    'audio/x-xm' =>
    array (
      'desc' =>
      array (
        0 => 'FastTracker II audio',
      ),
      'e' =>
      array (
        0 => 'xm',
      ),
    ),
    'audio/x-xmf' =>
    array (
      'a' =>
      array (
        0 => 'audio/xmf',
      ),
      'desc' =>
      array (
        0 => 'XMF audio',
        1 => 'XMF: eXtensible Music Format',
      ),
      'e' =>
      array (
        0 => 'xmf',
      ),
    ),
    'audio/x.sf3' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Audio',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'au.sf3',
        1 => 'sf3',
      ),
    ),
    'audio/xm' =>
    array (
      'e' =>
      array (
        0 => 'xm',
      ),
    ),
    'chemical/x-cdx' =>
    array (
      'e' =>
      array (
        0 => 'cdx',
      ),
    ),
    'chemical/x-cif' =>
    array (
      'e' =>
      array (
        0 => 'cif',
      ),
    ),
    'chemical/x-cmdf' =>
    array (
      'e' =>
      array (
        0 => 'cmdf',
      ),
    ),
    'chemical/x-cml' =>
    array (
      'e' =>
      array (
        0 => 'cml',
      ),
    ),
    'chemical/x-csml' =>
    array (
      'e' =>
      array (
        0 => 'csml',
      ),
    ),
    'chemical/x-pdb' =>
    array (
      'desc' =>
      array (
        0 => 'Protein Data Bank file',
      ),
      'e' =>
      array (
        0 => 'pdb',
        1 => 'brk',
      ),
    ),
    'chemical/x-xyz' =>
    array (
      'e' =>
      array (
        0 => 'xyz',
      ),
    ),
    'font/collection' =>
    array (
      'desc' =>
      array (
        0 => 'Font collection',
      ),
      'e' =>
      array (
        0 => 'ttc',
      ),
    ),
    'font/otf' =>
    array (
      'a' =>
      array (
        0 => 'application/x-font-otf',
      ),
      'desc' =>
      array (
        0 => 'OpenType font',
      ),
      'e' =>
      array (
        0 => 'otf',
      ),
    ),
    'font/ttf' =>
    array (
      'a' =>
      array (
        0 => 'application/x-font-ttf',
      ),
      'desc' =>
      array (
        0 => 'TrueType font',
      ),
      'e' =>
      array (
        0 => 'ttf',
      ),
    ),
    'font/woff' =>
    array (
      'a' =>
      array (
        0 => 'application/font-woff',
      ),
      'desc' =>
      array (
        0 => 'WOFF font',
        1 => 'WOFF: Web Open Font Format',
      ),
      'e' =>
      array (
        0 => 'woff',
      ),
    ),
    'font/woff2' =>
    array (
      'desc' =>
      array (
        0 => 'WOFF2 font',
        1 => 'WOFF2: Web Open Font Format 2.0',
      ),
      'e' =>
      array (
        0 => 'woff2',
      ),
    ),
    'font/x-fontobene' =>
    array (
      'desc' =>
      array (
        0 => 'FontoBene stroke font',
      ),
      'e' =>
      array (
        0 => 'bene',
      ),
    ),
    'image/apng' =>
    array (
      'a' =>
      array (
        0 => 'image/vnd.mozilla.apng',
      ),
      'desc' =>
      array (
        0 => 'Animated PNG image',
        1 => 'PNG: Portable Network Graphics',
      ),
      'e' =>
      array (
        0 => 'apng',
        1 => 'png',
      ),
    ),
    'image/astc' =>
    array (
      'desc' =>
      array (
        0 => 'ASTC texture',
        1 => 'ASTC: Advanced Scalable Texture Compression',
      ),
      'e' =>
      array (
        0 => 'astc',
      ),
    ),
    'image/avci' =>
    array (
      'desc' =>
      array (
        0 => 'AVC-encoded image encapsulated in HEIF',
      ),
      'e' =>
      array (
        0 => 'avci',
      ),
    ),
    'image/avif' =>
    array (
      'a' =>
      array (
        0 => 'image/avif-sequence',
      ),
      'desc' =>
      array (
        0 => 'AVIF image',
        1 => 'AVIF: AV1 Image File Format',
      ),
      'e' =>
      array (
        0 => 'avif',
        1 => 'avifs',
      ),
    ),
    'image/bmp' =>
    array (
      'a' =>
      array (
        0 => 'image/x-bmp',
        1 => 'image/x-ms-bmp',
      ),
      'desc' =>
      array (
        0 => 'Windows BMP image',
      ),
      'e' =>
      array (
        0 => 'bmp',
        1 => 'dib',
      ),
    ),
    'image/cgm' =>
    array (
      'desc' =>
      array (
        0 => 'CGM image',
        1 => 'CGM: Computer Graphics Metafile',
      ),
      'e' =>
      array (
        0 => 'cgm',
      ),
    ),
    'image/dpx' =>
    array (
      'desc' =>
      array (
        0 => 'DPX image',
        1 => 'DPX: Digital Moving Picture Exchange',
      ),
      'e' =>
      array (
        0 => 'dpx',
      ),
    ),
    'image/emf' =>
    array (
      'a' =>
      array (
        0 => 'image/x-emf',
        1 => 'application/x-emf',
        2 => 'application/emf',
      ),
      'desc' =>
      array (
        0 => 'EMF image',
        1 => 'EMF: Enhanced MetaFile',
      ),
      'e' =>
      array (
        0 => 'emf',
      ),
    ),
    'image/g3fax' =>
    array (
      'a' =>
      array (
        0 => 'image/fax-g3',
      ),
      'desc' =>
      array (
        0 => 'CCITT G3 fax image',
        1 => 'CCITT: Comité Consultatif International Téléphonique et Télégraphique',
      ),
      'e' =>
      array (
        0 => 'g3',
      ),
    ),
    'image/gif' =>
    array (
      'desc' =>
      array (
        0 => 'GIF image',
        1 => 'GIF: Graphics Interchange Format',
      ),
      'e' =>
      array (
        0 => 'gif',
      ),
    ),
    'image/heic' =>
    array (
      'e' =>
      array (
        0 => 'heic',
      ),
    ),
    'image/heic-sequence' =>
    array (
      'e' =>
      array (
        0 => 'heics',
      ),
    ),
    'image/heif' =>
    array (
      'desc' =>
      array (
        0 => 'HEIF image',
        1 => 'HEIF: High Efficiency Image File',
      ),
      'e' =>
      array (
        0 => 'heif',
        1 => 'heic',
        2 => 'hif',
      ),
    ),
    'image/heif-sequence' =>
    array (
      'e' =>
      array (
        0 => 'heifs',
      ),
    ),
    'image/hej2k' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG 2000 image encapsulated in HEIF',
      ),
      'e' =>
      array (
        0 => 'hej2',
      ),
    ),
    'image/ief' =>
    array (
      'desc' =>
      array (
        0 => 'IEF image',
      ),
      'e' =>
      array (
        0 => 'ief',
      ),
    ),
    'image/j2c' =>
    array (
      'a' =>
      array (
        0 => 'image/x-jp2-codestream',
      ),
      'desc' =>
      array (
        0 => 'JPEG-2000 codestream',
      ),
      'e' =>
      array (
        0 => 'j2c',
        1 => 'j2k',
        2 => 'jpc',
      ),
    ),
    'image/jls' =>
    array (
      'a' =>
      array (
        0 => 'image/x.jls',
      ),
      'desc' =>
      array (
        0 => 'JPEG-LS image',
      ),
      'e' =>
      array (
        0 => 'jls',
      ),
    ),
    'image/jp2' =>
    array (
      'a' =>
      array (
        0 => 'image/jpeg2000',
        1 => 'image/jpeg2000-image',
        2 => 'image/x-jpeg2000-image',
      ),
      'desc' =>
      array (
        0 => 'JPEG-2000 JP2 image',
        1 => 'JP2: JPEG-2000',
      ),
      'e' =>
      array (
        0 => 'jp2',
        1 => 'jpg2',
      ),
    ),
    'image/jpeg' =>
    array (
      'a' =>
      array (
        0 => 'image/pjpeg',
      ),
      'desc' =>
      array (
        0 => 'JPEG image',
        1 => 'JPEG: Joint Photographic Experts Group',
      ),
      'e' =>
      array (
        0 => 'jpeg',
        1 => 'jpg',
        2 => 'jpe',
        3 => 'jfif',
      ),
    ),
    'image/jph' =>
    array (
      'desc' =>
      array (
        0 => 'High-Throughput JPEG 2000 image',
      ),
      'e' =>
      array (
        0 => 'jph',
      ),
    ),
    'image/jphc' =>
    array (
      'desc' =>
      array (
        0 => 'High-Throughput JPEG 2000 codestream',
      ),
      'e' =>
      array (
        0 => 'jhc',
      ),
    ),
    'image/jpm' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG-2000 JPM image',
        1 => 'JPM: JPEG-2000 Mixed',
      ),
      'e' =>
      array (
        0 => 'jpm',
        1 => 'jpgm',
      ),
    ),
    'image/jpx' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG-2000 JPX image',
        1 => 'JPX: JPEG-2000 eXtended',
      ),
      'e' =>
      array (
        0 => 'jpf',
        1 => 'jpx',
      ),
    ),
    'image/jxl' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG XL image',
      ),
      'e' =>
      array (
        0 => 'jxl',
      ),
    ),
    'image/jxr' =>
    array (
      'a' =>
      array (
        0 => 'image/vnd.ms-photo',
      ),
      'desc' =>
      array (
        0 => 'JPEG XR image',
        1 => 'XR: Extended Range',
      ),
      'e' =>
      array (
        0 => 'jxr',
        1 => 'hdp',
        2 => 'wdp',
      ),
    ),
    'image/jxs' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG XS image',
      ),
      'e' =>
      array (
        0 => 'jxs',
      ),
    ),
    'image/jxsc' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG XS codestream',
      ),
      'e' =>
      array (
        0 => 'jxsc',
        1 => 'jxs',
      ),
    ),
    'image/jxsi' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG XS image encapsulated in HEIF',
      ),
      'e' =>
      array (
        0 => 'jxsi',
      ),
    ),
    'image/jxss' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG XS image sequence encapsulated in HEIF',
      ),
      'e' =>
      array (
        0 => 'jxss',
      ),
    ),
    'image/ktx' =>
    array (
      'desc' =>
      array (
        0 => 'Khronos texture image',
      ),
      'e' =>
      array (
        0 => 'ktx',
      ),
    ),
    'image/ktx2' =>
    array (
      'desc' =>
      array (
        0 => 'Khronos texture image',
      ),
      'e' =>
      array (
        0 => 'ktx2',
      ),
    ),
    'image/openraster' =>
    array (
      'desc' =>
      array (
        0 => 'OpenRaster image',
      ),
      'e' =>
      array (
        0 => 'ora',
      ),
    ),
    'image/png' =>
    array (
      'desc' =>
      array (
        0 => 'PNG image',
        1 => 'PNG: Portable Network Graphics',
      ),
      'e' =>
      array (
        0 => 'png',
      ),
    ),
    'image/prs.btif' =>
    array (
      'e' =>
      array (
        0 => 'btif',
      ),
    ),
    'image/pwg-raster' =>
    array (
      'desc' =>
      array (
        0 => 'PWG raster image',
        1 => 'PWG: Printer Working Group',
      ),
      'e' =>
      array (
        0 => 'pwg',
      ),
    ),
    'image/qoi' =>
    array (
      'desc' =>
      array (
        0 => 'Quite OK Image Format',
      ),
      'e' =>
      array (
        0 => 'qoi',
      ),
    ),
    'image/rle' =>
    array (
      'desc' =>
      array (
        0 => 'RLE bitmap image',
        1 => 'RLE: Run Length Encoded',
      ),
      'e' =>
      array (
        0 => 'rle',
      ),
    ),
    'image/sgi' =>
    array (
      'e' =>
      array (
        0 => 'sgi',
      ),
    ),
    'image/svg+xml' =>
    array (
      'desc' =>
      array (
        0 => 'SVG image',
        1 => 'SVG: Scalable Vector Graphics',
      ),
      'e' =>
      array (
        0 => 'svg',
        1 => 'svgz',
      ),
    ),
    'image/svg+xml-compressed' =>
    array (
      'desc' =>
      array (
        0 => 'Compressed SVG image',
        1 => 'SVG: Scalable Vector Graphics',
      ),
      'e' =>
      array (
        0 => 'svgz',
        1 => 'svg.gz',
      ),
    ),
    'image/tiff' =>
    array (
      'desc' =>
      array (
        0 => 'TIFF image',
        1 => 'TIFF: Tagged Image File Format',
      ),
      'e' =>
      array (
        0 => 'tiff',
        1 => 'tif',
      ),
    ),
    'image/vnd.adobe.photoshop' =>
    array (
      'a' =>
      array (
        0 => 'image/psd',
        1 => 'image/x-psd',
        2 => 'image/photoshop',
        3 => 'image/x-photoshop',
        4 => 'application/photoshop',
        5 => 'application/x-photoshop',
      ),
      'desc' =>
      array (
        0 => 'Photoshop image',
      ),
      'e' =>
      array (
        0 => 'psd',
      ),
    ),
    'image/vnd.dece.graphic' =>
    array (
      'e' =>
      array (
        0 => 'uvi',
        1 => 'uvvi',
        2 => 'uvg',
        3 => 'uvvg',
      ),
    ),
    'image/vnd.djvu' =>
    array (
      'a' =>
      array (
        0 => 'image/x-djvu',
        1 => 'image/x.djvu',
      ),
      'desc' =>
      array (
        0 => 'DjVu image',
      ),
      'e' =>
      array (
        0 => 'djvu',
        1 => 'djv',
      ),
    ),
    'image/vnd.djvu+multipage' =>
    array (
      'desc' =>
      array (
        0 => 'DjVu document',
      ),
      'e' =>
      array (
        0 => 'djvu',
        1 => 'djv',
      ),
    ),
    'image/vnd.dvb.subtitle' =>
    array (
      'e' =>
      array (
        0 => 'sub',
      ),
    ),
    'image/vnd.dwg' =>
    array (
      'desc' =>
      array (
        0 => 'AutoCAD image',
      ),
      'e' =>
      array (
        0 => 'dwg',
      ),
    ),
    'image/vnd.dxf' =>
    array (
      'desc' =>
      array (
        0 => 'DXF vector image',
      ),
      'e' =>
      array (
        0 => 'dxf',
      ),
    ),
    'image/vnd.fastbidsheet' =>
    array (
      'e' =>
      array (
        0 => 'fbs',
      ),
    ),
    'image/vnd.fpx' =>
    array (
      'a' =>
      array (
        0 => 'image/x-fpx',
      ),
      'desc' =>
      array (
        0 => 'FlashPix image',
      ),
      'e' =>
      array (
        0 => 'fpx',
      ),
    ),
    'image/vnd.fst' =>
    array (
      'e' =>
      array (
        0 => 'fst',
      ),
    ),
    'image/vnd.fujixerox.edmics-mmr' =>
    array (
      'e' =>
      array (
        0 => 'mmr',
      ),
    ),
    'image/vnd.fujixerox.edmics-rlc' =>
    array (
      'e' =>
      array (
        0 => 'rlc',
      ),
    ),
    'image/vnd.microsoft.icon' =>
    array (
      'a' =>
      array (
        0 => 'application/ico',
        1 => 'image/ico',
        2 => 'image/icon',
        3 => 'image/x-ico',
        4 => 'image/x-icon',
        5 => 'text/ico',
      ),
      'desc' =>
      array (
        0 => 'Windows icon',
      ),
      'e' =>
      array (
        0 => 'ico',
      ),
    ),
    'image/vnd.ms-dds' =>
    array (
      'a' =>
      array (
        0 => 'image/x-dds',
      ),
      'desc' =>
      array (
        0 => 'DirectDraw Surface',
      ),
      'e' =>
      array (
        0 => 'dds',
      ),
    ),
    'image/vnd.ms-modi' =>
    array (
      'desc' =>
      array (
        0 => 'MDI image',
        1 => 'MDI: Microsoft Document Imaging',
      ),
      'e' =>
      array (
        0 => 'mdi',
      ),
    ),
    'image/vnd.net-fpx' =>
    array (
      'e' =>
      array (
        0 => 'npx',
      ),
    ),
    'image/vnd.radiance' =>
    array (
      'a' =>
      array (
        0 => 'image/x-hdr',
      ),
      'desc' =>
      array (
        0 => 'Radiance HDR image',
      ),
      'e' =>
      array (
        0 => 'hdr',
        1 => 'pic',
        2 => 'rgbe',
        3 => 'xyze',
      ),
    ),
    'image/vnd.rn-realpix' =>
    array (
      'desc' =>
      array (
        0 => 'RealPix document',
      ),
      'e' =>
      array (
        0 => 'rp',
      ),
    ),
    'image/vnd.wap.wbmp' =>
    array (
      'desc' =>
      array (
        0 => 'WBMP image',
        1 => 'WBMP: WAP bitmap',
      ),
      'e' =>
      array (
        0 => 'wbmp',
      ),
    ),
    'image/vnd.xiff' =>
    array (
      'e' =>
      array (
        0 => 'xif',
      ),
    ),
    'image/vnd.zbrush.pcx' =>
    array (
      'a' =>
      array (
        0 => 'image/x-pcx',
      ),
      'desc' =>
      array (
        0 => 'PCX image',
        1 => 'PCX: PiCture eXchange',
      ),
      'e' =>
      array (
        0 => 'pcx',
      ),
    ),
    'image/webp' =>
    array (
      'desc' =>
      array (
        0 => 'WebP image',
      ),
      'e' =>
      array (
        0 => 'webp',
      ),
    ),
    'image/wmf' =>
    array (
      'a' =>
      array (
        0 => 'image/x-wmf',
        1 => 'image/x-win-metafile',
        2 => 'application/x-wmf',
        3 => 'application/wmf',
        4 => 'application/x-msmetafile',
      ),
      'desc' =>
      array (
        0 => 'WMF image',
        1 => 'WMF: Windows Metafile',
      ),
      'e' =>
      array (
        0 => 'wmf',
        1 => 'emz',
      ),
    ),
    'image/x-3ds' =>
    array (
      'desc' =>
      array (
        0 => '3D Studio image',
      ),
      'e' =>
      array (
        0 => '3ds',
      ),
    ),
    'image/x-adobe-dng' =>
    array (
      'desc' =>
      array (
        0 => 'Adobe DNG negative',
        1 => 'DNG: Digital Negative',
      ),
      'e' =>
      array (
        0 => 'dng',
      ),
    ),
    'image/x-applix-graphics' =>
    array (
      'desc' =>
      array (
        0 => 'Applix Graphics image',
      ),
      'e' =>
      array (
        0 => 'ag',
      ),
    ),
    'image/x-aseprite' =>
    array (
      'desc' =>
      array (
        0 => 'Aseprite image',
        1 => 'ASE: Allegro Sprite Editor',
      ),
      'e' =>
      array (
        0 => 'ase',
        1 => 'aseprite',
      ),
    ),
    'image/x-bzeps' =>
    array (
      'desc' =>
      array (
        0 => 'EPS image (bzip2-compressed)',
      ),
      'e' =>
      array (
        0 => 'eps.bz2',
        1 => 'epsi.bz2',
        2 => 'epsf.bz2',
      ),
    ),
    'image/x-canon-cr2' =>
    array (
      'desc' =>
      array (
        0 => 'Canon CR2 raw image',
        1 => 'CR2: Canon Raw 2',
      ),
      'e' =>
      array (
        0 => 'cr2',
      ),
    ),
    'image/x-canon-cr3' =>
    array (
      'desc' =>
      array (
        0 => 'Canon CR3 raw image',
        1 => 'CR3: Canon Raw 3',
      ),
      'e' =>
      array (
        0 => 'cr3',
      ),
    ),
    'image/x-canon-crw' =>
    array (
      'desc' =>
      array (
        0 => 'Canon CRW raw image',
        1 => 'CRW: Canon RaW',
      ),
      'e' =>
      array (
        0 => 'crw',
      ),
    ),
    'image/x-cmu-raster' =>
    array (
      'desc' =>
      array (
        0 => 'CMU raster image',
      ),
      'e' =>
      array (
        0 => 'ras',
      ),
    ),
    'image/x-cmx' =>
    array (
      'e' =>
      array (
        0 => 'cmx',
      ),
    ),
    'image/x-compressed-xcf' =>
    array (
      'desc' =>
      array (
        0 => 'Compressed GIMP image',
      ),
      'e' =>
      array (
        0 => 'xcf.gz',
        1 => 'xcf.bz2',
      ),
    ),
    'image/x-eps' =>
    array (
      'desc' =>
      array (
        0 => 'EPS image',
        1 => 'EPS: Encapsulated PostScript',
      ),
      'e' =>
      array (
        0 => 'eps',
        1 => 'epsi',
        2 => 'epsf',
      ),
    ),
    'image/x-epson-erf' =>
    array (
      'desc' =>
      array (
        0 => 'Epson ERF raw image',
      ),
      'e' =>
      array (
        0 => 'erf',
      ),
    ),
    'image/x-exr' =>
    array (
      'desc' =>
      array (
        0 => 'EXR image',
      ),
      'e' =>
      array (
        0 => 'exr',
      ),
    ),
    'image/x-farbfeld' =>
    array (
      'desc' =>
      array (
        0 => 'Farbfeld',
      ),
      'e' =>
      array (
        0 => 'ff',
      ),
    ),
    'image/x-flipper-fxbm' =>
    array (
      'desc' =>
      array (
        0 => 'Flipper Zero bitmap sprite',
      ),
      'e' =>
      array (
        0 => 'fxbm',
      ),
    ),
    'image/x-freehand' =>
    array (
      'e' =>
      array (
        0 => 'fh',
        1 => 'fhc',
        2 => 'fh4',
        3 => 'fh5',
        4 => 'fh7',
      ),
    ),
    'image/x-fuji-raf' =>
    array (
      'desc' =>
      array (
        0 => 'Fuji RAF raw image',
        1 => 'RAF: RAw Format',
      ),
      'e' =>
      array (
        0 => 'raf',
      ),
    ),
    'image/x-gimp-gbr' =>
    array (
      'desc' =>
      array (
        0 => 'GIMP brush',
      ),
      'e' =>
      array (
        0 => 'gbr',
      ),
    ),
    'image/x-gimp-gih' =>
    array (
      'desc' =>
      array (
        0 => 'GIMP brush pipe',
      ),
      'e' =>
      array (
        0 => 'gih',
      ),
    ),
    'image/x-gimp-pat' =>
    array (
      'desc' =>
      array (
        0 => 'GIMP pattern',
      ),
      'e' =>
      array (
        0 => 'pat',
      ),
    ),
    'image/x-gzeps' =>
    array (
      'desc' =>
      array (
        0 => 'EPS image (gzip-compressed)',
      ),
      'e' =>
      array (
        0 => 'eps.gz',
        1 => 'epsi.gz',
        2 => 'epsf.gz',
      ),
    ),
    'image/x-hasselblad-3fr' =>
    array (
      'desc' =>
      array (
        0 => 'Hasselblad 3FR raw image',
      ),
      'e' =>
      array (
        0 => '3fr',
      ),
    ),
    'image/x-hasselblad-fff' =>
    array (
      'desc' =>
      array (
        0 => 'Hasselblad FFF raw image',
      ),
      'e' =>
      array (
        0 => 'fff',
      ),
    ),
    'image/x-icns' =>
    array (
      'desc' =>
      array (
        0 => 'MacOS X icon',
      ),
      'e' =>
      array (
        0 => 'icns',
      ),
    ),
    'image/x-ilbm' =>
    array (
      'a' =>
      array (
        0 => 'image/x-iff',
      ),
      'desc' =>
      array (
        0 => 'ILBM image',
        1 => 'ILBM: InterLeaved BitMap',
      ),
      'e' =>
      array (
        0 => 'iff',
        1 => 'ilbm',
        2 => 'lbm',
      ),
    ),
    'image/x-jng' =>
    array (
      'desc' =>
      array (
        0 => 'JNG image',
        1 => 'JNG: JPEG Network Graphics',
      ),
      'e' =>
      array (
        0 => 'jng',
      ),
    ),
    'image/x-kiss-cel' =>
    array (
      'desc' =>
      array (
        0 => 'KiSS cel',
        1 => 'KiSS: Kisekae Set System',
      ),
      'e' =>
      array (
        0 => 'cel',
        1 => 'kcf',
      ),
    ),
    'image/x-kodak-dcr' =>
    array (
      'desc' =>
      array (
        0 => 'Kodak DCR raw image',
        1 => 'DCR: Digital Camera Raw',
      ),
      'e' =>
      array (
        0 => 'dcr',
      ),
    ),
    'image/x-kodak-k25' =>
    array (
      'desc' =>
      array (
        0 => 'Kodak K25 raw image',
        1 => 'K25: Kodak DC25',
      ),
      'e' =>
      array (
        0 => 'k25',
      ),
    ),
    'image/x-kodak-kdc' =>
    array (
      'desc' =>
      array (
        0 => 'Kodak KDC raw image',
        1 => 'KDC: Kodak Digital Camera',
      ),
      'e' =>
      array (
        0 => 'kdc',
      ),
    ),
    'image/x-leaf-mos' =>
    array (
      'desc' =>
      array (
        0 => 'Leaf MOS raw image',
      ),
      'e' =>
      array (
        0 => 'mos',
      ),
    ),
    'image/x-lwo' =>
    array (
      'desc' =>
      array (
        0 => 'LightWave object',
      ),
      'e' =>
      array (
        0 => 'lwo',
        1 => 'lwob',
      ),
    ),
    'image/x-lws' =>
    array (
      'desc' =>
      array (
        0 => 'LightWave scene',
      ),
      'e' =>
      array (
        0 => 'lws',
      ),
    ),
    'image/x-macpaint' =>
    array (
      'desc' =>
      array (
        0 => 'MacPaint Bitmap image',
      ),
      'e' =>
      array (
        0 => 'pntg',
      ),
    ),
    'image/x-mamiya-mef' =>
    array (
      'desc' =>
      array (
        0 => 'Mamiya MEF raw image',
      ),
      'e' =>
      array (
        0 => 'mef',
      ),
    ),
    'image/x-minolta-mdc' =>
    array (
      'desc' =>
      array (
        0 => 'Minolta MDC raw image',
      ),
      'e' =>
      array (
        0 => 'mdc',
      ),
    ),
    'image/x-minolta-mrw' =>
    array (
      'desc' =>
      array (
        0 => 'Minolta MRW raw image',
        1 => 'MRW: Minolta RaW',
      ),
      'e' =>
      array (
        0 => 'mrw',
      ),
    ),
    'image/x-mrsid-image' =>
    array (
      'e' =>
      array (
        0 => 'sid',
      ),
    ),
    'image/x-msod' =>
    array (
      'desc' =>
      array (
        0 => 'Office drawing',
      ),
      'e' =>
      array (
        0 => 'msod',
      ),
    ),
    'image/x-nikon-nef' =>
    array (
      'desc' =>
      array (
        0 => 'Nikon NEF raw image',
        1 => 'NEF: Nikon Electronic Format',
      ),
      'e' =>
      array (
        0 => 'nef',
      ),
    ),
    'image/x-nikon-nrw' =>
    array (
      'desc' =>
      array (
        0 => 'Nikon NRW raw image',
      ),
      'e' =>
      array (
        0 => 'nrw',
      ),
    ),
    'image/x-olympus-orf' =>
    array (
      'desc' =>
      array (
        0 => 'Olympus ORF raw image',
        1 => 'ORF: Olympus Raw Format',
      ),
      'e' =>
      array (
        0 => 'orf',
      ),
    ),
    'image/x-panasonic-rw' =>
    array (
      'a' =>
      array (
        0 => 'image/x-panasonic-raw',
      ),
      'desc' =>
      array (
        0 => 'Panasonic raw image',
      ),
      'e' =>
      array (
        0 => 'raw',
      ),
    ),
    'image/x-panasonic-rw2' =>
    array (
      'a' =>
      array (
        0 => 'image/x-panasonic-raw2',
      ),
      'desc' =>
      array (
        0 => 'Panasonic raw image',
      ),
      'e' =>
      array (
        0 => 'rw2',
        1 => 'rwl',
      ),
    ),
    'image/x-pentax-pef' =>
    array (
      'desc' =>
      array (
        0 => 'Pentax PEF raw image',
        1 => 'PEF: Pentax Electronic Format',
      ),
      'e' =>
      array (
        0 => 'pef',
      ),
    ),
    'image/x-pfm' =>
    array (
      'desc' =>
      array (
        0 => 'Portable FloatMap',
      ),
      'e' =>
      array (
        0 => 'pfm',
      ),
    ),
    'image/x-phaseone-iiq' =>
    array (
      'desc' =>
      array (
        0 => 'Phaseone IIQ raw image',
      ),
      'e' =>
      array (
        0 => 'iiq',
      ),
    ),
    'image/x-phm' =>
    array (
      'desc' =>
      array (
        0 => 'Portable HalfMap',
      ),
      'e' =>
      array (
        0 => 'phm',
      ),
    ),
    'image/x-photo-cd' =>
    array (
      'desc' =>
      array (
        0 => 'PCD image',
        1 => 'PCD: PhotoCD',
      ),
      'e' =>
      array (
        0 => 'pcd',
      ),
    ),
    'image/x-pict' =>
    array (
      'desc' =>
      array (
        0 => 'Macintosh Quickdraw/PICT drawing',
      ),
      'e' =>
      array (
        0 => 'pic',
        1 => 'pct',
        2 => 'pict',
        3 => 'pict1',
        4 => 'pict2',
      ),
    ),
    'image/x-portable-anymap' =>
    array (
      'desc' =>
      array (
        0 => 'PNM image',
        1 => 'PNM: Portable Anymap',
      ),
      'e' =>
      array (
        0 => 'pnm',
      ),
    ),
    'image/x-portable-arbitrarymap' =>
    array (
      'desc' =>
      array (
        0 => 'PAM image',
        1 => 'PAM: Portable Arbitrary Map',
      ),
      'e' =>
      array (
        0 => 'pam',
      ),
    ),
    'image/x-portable-bitmap' =>
    array (
      'desc' =>
      array (
        0 => 'PBM image',
        1 => 'PBM: Portable BitMap',
      ),
      'e' =>
      array (
        0 => 'pbm',
      ),
    ),
    'image/x-portable-graymap' =>
    array (
      'desc' =>
      array (
        0 => 'PGM image',
        1 => 'PGM: Portable GrayMap',
      ),
      'e' =>
      array (
        0 => 'pgm',
      ),
    ),
    'image/x-portable-pixmap' =>
    array (
      'desc' =>
      array (
        0 => 'PPM image',
        1 => 'PPM: Portable PixMap',
      ),
      'e' =>
      array (
        0 => 'ppm',
      ),
    ),
    'image/x-pxr' =>
    array (
      'desc' =>
      array (
        0 => 'Pixar raster',
      ),
      'e' =>
      array (
        0 => 'pxr',
      ),
    ),
    'image/x-quicktime' =>
    array (
      'desc' =>
      array (
        0 => 'QuickTime image',
      ),
      'e' =>
      array (
        0 => 'qtif',
        1 => 'qif',
      ),
    ),
    'image/x-rgb' =>
    array (
      'desc' =>
      array (
        0 => 'RGB image',
      ),
      'e' =>
      array (
        0 => 'rgb',
      ),
    ),
    'image/x-samsung-srw' =>
    array (
      'desc' =>
      array (
        0 => 'Samsung SRW raw image',
      ),
      'e' =>
      array (
        0 => 'srw',
      ),
    ),
    'image/x-sct' =>
    array (
      'desc' =>
      array (
        0 => 'Scitex CT',
        1 => 'CT: Continuous Tone',
      ),
      'e' =>
      array (
        0 => 'sct',
      ),
    ),
    'image/x-sgi' =>
    array (
      'desc' =>
      array (
        0 => 'SGI image',
      ),
      'e' =>
      array (
        0 => 'sgi',
      ),
    ),
    'image/x-sigma-x3f' =>
    array (
      'desc' =>
      array (
        0 => 'Sigma X3F raw image',
        1 => 'X3F: X3 Foveon',
      ),
      'e' =>
      array (
        0 => 'x3f',
      ),
    ),
    'image/x-sinar-sti' =>
    array (
      'desc' =>
      array (
        0 => 'Sinar STI raw image',
      ),
      'e' =>
      array (
        0 => 'sti',
      ),
    ),
    'image/x-skencil' =>
    array (
      'desc' =>
      array (
        0 => 'Skencil document',
      ),
      'e' =>
      array (
        0 => 'sk',
        1 => 'sk1',
      ),
    ),
    'image/x-sony-arw' =>
    array (
      'desc' =>
      array (
        0 => 'Sony ARW raw image',
        1 => 'ARW: Alpha Raw format',
      ),
      'e' =>
      array (
        0 => 'arw',
      ),
    ),
    'image/x-sony-sr2' =>
    array (
      'desc' =>
      array (
        0 => 'Sony SR2 raw image',
        1 => 'SR2: Sony Raw format 2',
      ),
      'e' =>
      array (
        0 => 'sr2',
      ),
    ),
    'image/x-sony-srf' =>
    array (
      'desc' =>
      array (
        0 => 'Sony SRF raw image',
        1 => 'SRF: Sony Raw Format',
      ),
      'e' =>
      array (
        0 => 'srf',
      ),
    ),
    'image/x-sun-raster' =>
    array (
      'desc' =>
      array (
        0 => 'Sun raster image',
      ),
      'e' =>
      array (
        0 => 'sun',
      ),
    ),
    'image/x-tga' =>
    array (
      'a' =>
      array (
        0 => 'application/tga',
        1 => 'application/x-targa',
        2 => 'application/x-tga',
        3 => 'image/targa',
        4 => 'image/tga',
        5 => 'image/x-icb',
        6 => 'image/x-targa',
      ),
      'desc' =>
      array (
        0 => 'TGA image',
        1 => 'TGA: Truevision Graphics Adapter',
      ),
      'e' =>
      array (
        0 => 'tga',
        1 => 'icb',
        2 => 'tpic',
        3 => 'vda',
        4 => 'vst',
      ),
    ),
    'image/x-tim' =>
    array (
      'desc' =>
      array (
        0 => 'PlayStation graphics',
      ),
      'e' =>
      array (
        0 => 'tim',
      ),
    ),
    'image/x-win-bitmap' =>
    array (
      'desc' =>
      array (
        0 => 'Windows cursor',
      ),
      'e' =>
      array (
        0 => 'cur',
      ),
    ),
    'image/x-xbitmap' =>
    array (
      'desc' =>
      array (
        0 => 'XBM image',
        1 => 'XBM: X BitMap',
      ),
      'e' =>
      array (
        0 => 'xbm',
      ),
    ),
    'image/x-xcf' =>
    array (
      'desc' =>
      array (
        0 => 'GIMP image',
      ),
      'e' =>
      array (
        0 => 'xcf',
      ),
    ),
    'image/x-xfig' =>
    array (
      'desc' =>
      array (
        0 => 'XFig image',
      ),
      'e' =>
      array (
        0 => 'fig',
      ),
    ),
    'image/x-xpixmap' =>
    array (
      'a' =>
      array (
        0 => 'image/x-xpm',
      ),
      'desc' =>
      array (
        0 => 'XPM image',
        1 => 'XPM: X PixMap',
      ),
      'e' =>
      array (
        0 => 'xpm',
      ),
    ),
    'image/x-xv-thumbnail' =>
    array (
      'desc' =>
      array (
        0 => 'xv thumbnail',
        1 => 'XV: XV image viewer',
      ),
      'e' =>
      array (
        0 => 'p7',
      ),
    ),
    'image/x-xwindowdump' =>
    array (
      'desc' =>
      array (
        0 => 'X window image',
      ),
      'e' =>
      array (
        0 => 'xwd',
      ),
    ),
    'image/x.sf3' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Image',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'img.sf3',
        1 => 'sf3',
      ),
    ),
    'image/x.sf3-vector' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Vector Graphic',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'vec.sf3',
        1 => 'sf3',
      ),
    ),
    'message/rfc822' =>
    array (
      'desc' =>
      array (
        0 => 'Email message',
      ),
      'e' =>
      array (
        0 => 'eml',
        1 => 'mime',
      ),
    ),
    'model/3mf' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.ms-3mfdocument',
      ),
      'desc' =>
      array (
        0 => '3MF document',
        1 => '3MF: 3D Manufacturing Format',
      ),
      'e' =>
      array (
        0 => '3mf',
      ),
    ),
    'model/e57' =>
    array (
      'desc' =>
      array (
        0 => 'E57 3D imaging data',
      ),
      'e' =>
      array (
        0 => 'e57',
      ),
    ),
    'model/gltf+json' =>
    array (
      'desc' =>
      array (
        0 => 'glTF model',
        1 => 'glTF: GL Transmission Format',
      ),
      'e' =>
      array (
        0 => 'gltf',
      ),
    ),
    'model/gltf-binary' =>
    array (
      'desc' =>
      array (
        0 => 'glTF model',
        1 => 'glTF: GL Transmission Format',
      ),
      'e' =>
      array (
        0 => 'glb',
      ),
    ),
    'model/iges' =>
    array (
      'desc' =>
      array (
        0 => 'IGES document',
        1 => 'IGES: Initial Graphics Exchange Specification',
      ),
      'e' =>
      array (
        0 => 'igs',
        1 => 'iges',
      ),
    ),
    'model/mesh' =>
    array (
      'e' =>
      array (
        0 => 'msh',
        1 => 'mesh',
        2 => 'silo',
      ),
    ),
    'model/mtl' =>
    array (
      'desc' =>
      array (
        0 => 'OBJ 3D model material library',
      ),
      'e' =>
      array (
        0 => 'mtl',
      ),
    ),
    'model/obj' =>
    array (
      'a' =>
      array (
        0 => 'application/prs.wavefront-obj',
      ),
      'desc' =>
      array (
        0 => 'OBJ 3D model',
      ),
      'e' =>
      array (
        0 => 'obj',
      ),
    ),
    'model/step' =>
    array (
      'desc' =>
      array (
        0 => 'STEP 3D model',
      ),
      'e' =>
      array (
        0 => 'step',
        1 => 'stp',
      ),
    ),
    'model/step+zip' =>
    array (
      'desc' =>
      array (
        0 => 'Compressed STEP model',
      ),
      'e' =>
      array (
        0 => 'stpz',
      ),
    ),
    'model/stl' =>
    array (
      'a' =>
      array (
        0 => 'model/x.stl-ascii',
        1 => 'model/x.stl-binary',
      ),
      'desc' =>
      array (
        0 => 'STL 3D model',
        1 => 'STL: StereoLithography',
      ),
      'e' =>
      array (
        0 => 'stl',
      ),
    ),
    'model/vnd.collada+xml' =>
    array (
      'e' =>
      array (
        0 => 'dae',
      ),
    ),
    'model/vnd.dwf' =>
    array (
      'e' =>
      array (
        0 => 'dwf',
      ),
    ),
    'model/vnd.gdl' =>
    array (
      'e' =>
      array (
        0 => 'gdl',
      ),
    ),
    'model/vnd.godot.scene.binary' =>
    array (
      'desc' =>
      array (
        0 => 'Godot Engine binary scene',
      ),
      'e' =>
      array (
        0 => 'scn',
      ),
    ),
    'model/vnd.godot.scene.text' =>
    array (
      'desc' =>
      array (
        0 => 'Godot Engine text scene',
      ),
      'e' =>
      array (
        0 => 'tscn',
        1 => 'escn',
      ),
    ),
    'model/vnd.gtw' =>
    array (
      'e' =>
      array (
        0 => 'gtw',
      ),
    ),
    'model/vnd.usda' =>
    array (
      'desc' =>
      array (
        0 => 'Universal Scene Description ASCII document',
      ),
      'e' =>
      array (
        0 => 'usda',
        1 => 'usd',
      ),
    ),
    'model/vnd.usdz+zip' =>
    array (
      'desc' =>
      array (
        0 => 'Universal Scene Description archive',
      ),
      'e' =>
      array (
        0 => 'usdz',
      ),
    ),
    'model/vnd.vtu' =>
    array (
      'e' =>
      array (
        0 => 'vtu',
      ),
    ),
    'model/vrml' =>
    array (
      'desc' =>
      array (
        0 => 'VRML document',
        1 => 'VRML: Virtual Reality Modeling Language',
      ),
      'e' =>
      array (
        0 => 'wrl',
        1 => 'vrml',
        2 => 'vrm',
      ),
    ),
    'model/x-brep' =>
    array (
      'desc' =>
      array (
        0 => 'BREP 3D model',
        1 => 'BREP: Boundary REPresentation',
      ),
      'e' =>
      array (
        0 => 'brep',
      ),
    ),
    'model/x-usdc' =>
    array (
      'desc' =>
      array (
        0 => 'Universal Scene Description Crate document',
      ),
      'e' =>
      array (
        0 => 'usdc',
        1 => 'usd',
      ),
    ),
    'model/x.sf3' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 3D Model',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'mod.sf3',
        1 => 'sf3',
      ),
    ),
    'model/x.sf3-physics' =>
    array (
      'desc' =>
      array (
        0 => 'SF3 Physics Model',
        1 => 'SF3: Simple File Format Family',
      ),
      'e' =>
      array (
        0 => 'phys.sf3',
        1 => 'sf3',
      ),
    ),
    'model/x3d+binary' =>
    array (
      'e' =>
      array (
        0 => 'x3db',
        1 => 'x3dbz',
      ),
    ),
    'model/x3d+vrml' =>
    array (
      'e' =>
      array (
        0 => 'x3dv',
        1 => 'x3dvz',
      ),
    ),
    'model/x3d+xml' =>
    array (
      'e' =>
      array (
        0 => 'x3d',
        1 => 'x3dz',
      ),
    ),
    'text/cache-manifest' =>
    array (
      'desc' =>
      array (
        0 => 'Web application cache file',
      ),
      'e' =>
      array (
        0 => 'appcache',
        1 => 'manifest',
      ),
    ),
    'text/calendar' =>
    array (
      'a' =>
      array (
        0 => 'text/x-vcalendar',
        1 => 'application/ics',
      ),
      'desc' =>
      array (
        0 => 'VCS/ICS calendar',
        1 => 'VCS/ICS: vCalendar/iCalendar',
      ),
      'e' =>
      array (
        0 => 'ics',
        1 => 'ifb',
        2 => 'vcs',
        3 => 'icalendar',
      ),
    ),
    'text/cmml' =>
    array (
      'a' =>
      array (
        0 => 'text/x-cmml',
      ),
      'desc' =>
      array (
        0 => 'CMML document',
        1 => 'CMML: Continuous Media Markup Language',
      ),
      'e' =>
      array (
        0 => 'cmml',
      ),
    ),
    'text/css' =>
    array (
      'desc' =>
      array (
        0 => 'CSS stylesheet',
        1 => 'CSS: Cascading Style Sheets',
      ),
      'e' =>
      array (
        0 => 'css',
      ),
    ),
    'text/csv' =>
    array (
      'a' =>
      array (
        0 => 'text/x-comma-separated-values',
        1 => 'text/x-csv',
      ),
      'desc' =>
      array (
        0 => 'CSV document',
        1 => 'CSV: Comma Separated Values',
      ),
      'e' =>
      array (
        0 => 'csv',
      ),
    ),
    'text/csv-schema' =>
    array (
      'desc' =>
      array (
        0 => 'CSV Schema document',
        1 => 'CSV: Comma Separated Values',
      ),
      'e' =>
      array (
        0 => 'csvs',
      ),
    ),
    'text/gff3' =>
    array (
      'desc' =>
      array (
        0 => 'GFF3 genomic data',
        1 => 'GFF3: Generic Feature Format version 3',
      ),
      'e' =>
      array (
        0 => 'gff',
        1 => 'gff3',
      ),
    ),
    'text/html' =>
    array (
      'desc' =>
      array (
        0 => 'HTML document',
        1 => 'HTML: HyperText Markup Language',
      ),
      'e' =>
      array (
        0 => 'html',
        1 => 'htm',
      ),
    ),
    'text/javascript' =>
    array (
      'a' =>
      array (
        0 => 'application/x-javascript',
        1 => 'application/javascript',
        2 => 'text/jscript',
      ),
      'desc' =>
      array (
        0 => 'JavaScript program',
      ),
      'e' =>
      array (
        0 => 'js',
        1 => 'mjs',
        2 => 'cjs',
        3 => 'jsm',
      ),
    ),
    'text/jscript.encode' =>
    array (
      'desc' =>
      array (
        0 => 'Encoded JScript program',
      ),
      'e' =>
      array (
        0 => 'jse',
      ),
    ),
    'text/jsx' =>
    array (
      'desc' =>
      array (
        0 => 'JavaScript with embedded XML',
        1 => 'XML: eXtensible Markup Language',
      ),
      'e' =>
      array (
        0 => 'jsx',
      ),
    ),
    'text/julia' =>
    array (
      'desc' =>
      array (
        0 => 'Julia source code',
      ),
      'e' =>
      array (
        0 => 'jl',
      ),
    ),
    'text/markdown' =>
    array (
      'a' =>
      array (
        0 => 'text/x-markdown',
      ),
      'desc' =>
      array (
        0 => 'Markdown document',
      ),
      'e' =>
      array (
        0 => 'md',
        1 => 'mkd',
        2 => 'markdown',
      ),
    ),
    'text/mcfunction' =>
    array (
      'desc' =>
      array (
        0 => 'Minecraft function',
      ),
      'e' =>
      array (
        0 => 'mcfunction',
      ),
    ),
    'text/mcschema' =>
    array (
      'desc' =>
      array (
        0 => 'Minecraft add-on schema',
      ),
      'e' =>
      array (
        0 => 'mcschema',
      ),
    ),
    'text/n3' =>
    array (
      'desc' =>
      array (
        0 => 'Notation3 document',
      ),
      'e' =>
      array (
        0 => 'n3',
      ),
    ),
    'text/org' =>
    array (
      'desc' =>
      array (
        0 => 'Org-mode file',
      ),
      'e' =>
      array (
        0 => 'org',
      ),
    ),
    'text/plain' =>
    array (
      'desc' =>
      array (
        0 => 'Plain text document',
      ),
      'e' =>
      array (
        0 => 'txt',
        1 => 'text',
        2 => 'conf',
        3 => 'def',
        4 => 'list',
        5 => 'log',
        6 => 'in',
        7 => 'asc',
      ),
    ),
    'text/prs.fallenstein.rst' =>
    array (
      'a' =>
      array (
        0 => 'text/x-rst',
      ),
      'desc' =>
      array (
        0 => 'reStructuredText document',
      ),
      'e' =>
      array (
        0 => 'rst',
      ),
    ),
    'text/prs.lines.tag' =>
    array (
      'e' =>
      array (
        0 => 'dsc',
      ),
    ),
    'text/richtext' =>
    array (
      'desc' =>
      array (
        0 => 'Rich text document',
      ),
      'e' =>
      array (
        0 => 'rtx',
      ),
    ),
    'text/rust' =>
    array (
      'desc' =>
      array (
        0 => 'Rust source code',
      ),
      'e' =>
      array (
        0 => 'rs',
      ),
    ),
    'text/scriptlet' =>
    array (
      'desc' =>
      array (
        0 => 'Windows scriptlet',
      ),
      'e' =>
      array (
        0 => 'sct',
        1 => 'wsc',
      ),
    ),
    'text/sgml' =>
    array (
      'desc' =>
      array (
        0 => 'SGML document',
        1 => 'SGML: Standard Generalized Markup Language',
      ),
      'e' =>
      array (
        0 => 'sgml',
        1 => 'sgm',
      ),
    ),
    'text/slint' =>
    array (
      'desc' =>
      array (
        0 => 'Slint Language',
      ),
      'e' =>
      array (
        0 => 'slint',
      ),
    ),
    'text/snbt' =>
    array (
      'desc' =>
      array (
        0 => 'Minecraft SNBT',
        1 => 'SNBT: Stringified Named Binary Tag',
      ),
      'e' =>
      array (
        0 => 'snbt',
      ),
    ),
    'text/spdx' =>
    array (
      'desc' =>
      array (
        0 => 'SPDX document',
        1 => 'SPDX: Software Package Data Exchange',
      ),
      'e' =>
      array (
        0 => 'spdx',
      ),
    ),
    'text/tab-separated-values' =>
    array (
      'desc' =>
      array (
        0 => 'TSV document',
        1 => 'TSV: Tab Separated Values',
      ),
      'e' =>
      array (
        0 => 'tsv',
      ),
    ),
    'text/tcl' =>
    array (
      'a' =>
      array (
        0 => 'text/x-tcl',
      ),
      'desc' =>
      array (
        0 => 'Tcl script',
      ),
      'e' =>
      array (
        0 => 'tcl',
        1 => 'tk',
      ),
    ),
    'text/troff' =>
    array (
      'a' =>
      array (
        0 => 'application/x-troff',
        1 => 'text/x-troff',
      ),
      'desc' =>
      array (
        0 => 'Troff document',
      ),
      'e' =>
      array (
        0 => 't',
        1 => 'tr',
        2 => 'roff',
        3 => 'man',
        4 => 'me',
        5 => 'ms',
      ),
    ),
    'text/tsx' =>
    array (
      'desc' =>
      array (
        0 => 'TypeScript with embedded XML',
        1 => 'XML: eXtensible Markup Language',
      ),
      'e' =>
      array (
        0 => 'tsx',
      ),
    ),
    'text/turtle' =>
    array (
      'desc' =>
      array (
        0 => 'Turtle document',
      ),
      'e' =>
      array (
        0 => 'ttl',
      ),
    ),
    'text/uri-list' =>
    array (
      'e' =>
      array (
        0 => 'uri',
        1 => 'uris',
        2 => 'urls',
      ),
    ),
    'text/vbscript' =>
    array (
      'a' =>
      array (
        0 => 'text/vbs',
      ),
      'desc' =>
      array (
        0 => 'VBScript program',
      ),
      'e' =>
      array (
        0 => 'vbs',
      ),
    ),
    'text/vbscript.encode' =>
    array (
      'desc' =>
      array (
        0 => 'Encoded VBScript program',
      ),
      'e' =>
      array (
        0 => 'vbe',
      ),
    ),
    'text/vcard' =>
    array (
      'a' =>
      array (
        0 => 'text/directory',
        1 => 'text/x-vcard',
      ),
      'desc' =>
      array (
        0 => 'Electronic business card',
      ),
      'e' =>
      array (
        0 => 'vcard',
        1 => 'vcf',
        2 => 'vct',
        3 => 'gcrd',
      ),
    ),
    'text/vnd.curl' =>
    array (
      'e' =>
      array (
        0 => 'curl',
      ),
    ),
    'text/vnd.curl.dcurl' =>
    array (
      'e' =>
      array (
        0 => 'dcurl',
      ),
    ),
    'text/vnd.curl.mcurl' =>
    array (
      'e' =>
      array (
        0 => 'mcurl',
      ),
    ),
    'text/vnd.curl.scurl' =>
    array (
      'e' =>
      array (
        0 => 'scurl',
      ),
    ),
    'text/vnd.dvb.subtitle' =>
    array (
      'e' =>
      array (
        0 => 'sub',
      ),
    ),
    'text/vnd.familysearch.gedcom' =>
    array (
      'a' =>
      array (
        0 => 'application/x-gedcom',
        1 => 'text/gedcom',
      ),
      'desc' =>
      array (
        0 => 'GEDCOM family history',
        1 => 'GEDCOM: GEnealogical Data COMmunication',
      ),
      'e' =>
      array (
        0 => 'ged',
        1 => 'gedcom',
      ),
    ),
    'text/vnd.fly' =>
    array (
      'e' =>
      array (
        0 => 'fly',
      ),
    ),
    'text/vnd.fmi.flexstor' =>
    array (
      'e' =>
      array (
        0 => 'flx',
      ),
    ),
    'text/vnd.godot.gdscript' =>
    array (
      'a' =>
      array (
        0 => 'application/x-gdscript',
      ),
      'desc' =>
      array (
        0 => 'GDScript script',
      ),
      'e' =>
      array (
        0 => 'gd',
      ),
    ),
    'text/vnd.godot.gdshader' =>
    array (
      'a' =>
      array (
        0 => 'application/x-godot-shader',
      ),
      'desc' =>
      array (
        0 => 'Godot Engine shader',
      ),
      'e' =>
      array (
        0 => 'gdshader',
      ),
    ),
    'text/vnd.graphviz' =>
    array (
      'desc' =>
      array (
        0 => 'Graphviz DOT graph',
      ),
      'e' =>
      array (
        0 => 'gv',
        1 => 'dot',
      ),
    ),
    'text/vnd.in3d.3dml' =>
    array (
      'e' =>
      array (
        0 => '3dml',
      ),
    ),
    'text/vnd.in3d.spot' =>
    array (
      'e' =>
      array (
        0 => 'spot',
      ),
    ),
    'text/vnd.plantuml' =>
    array (
      'desc' =>
      array (
        0 => 'PlantUML Diagram',
      ),
      'e' =>
      array (
        0 => 'puml',
      ),
    ),
    'text/vnd.rn-realtext' =>
    array (
      'desc' =>
      array (
        0 => 'RealText document',
      ),
      'e' =>
      array (
        0 => 'rt',
      ),
    ),
    'text/vnd.senx.warpscript' =>
    array (
      'desc' =>
      array (
        0 => 'WarpScript source code',
      ),
      'e' =>
      array (
        0 => 'mc2',
      ),
    ),
    'text/vnd.sosi' =>
    array (
      'desc' =>
      array (
        0 => 'SOSI geographic data',
        1 => 'SOSI: Systematic Organization of Spatial Information',
      ),
      'e' =>
      array (
        0 => 'sos',
      ),
    ),
    'text/vnd.sun.j2me.app-descriptor' =>
    array (
      'desc' =>
      array (
        0 => 'JAD document',
        1 => 'JAD: Java Application Descriptor',
      ),
      'e' =>
      array (
        0 => 'jad',
      ),
    ),
    'text/vnd.trolltech.linguist' =>
    array (
      'a' =>
      array (
        0 => 'application/x-linguist',
        1 => 'text/vnd.qt.linguist',
      ),
      'desc' =>
      array (
        0 => 'Message catalog',
      ),
      'e' =>
      array (
        0 => 'ts',
      ),
    ),
    'text/vnd.typst' =>
    array (
      'a' =>
      array (
        0 => 'text/x-typst',
      ),
      'desc' =>
      array (
        0 => 'Typst document',
      ),
      'e' =>
      array (
        0 => 'typ',
      ),
    ),
    'text/vnd.wap.wml' =>
    array (
      'desc' =>
      array (
        0 => 'WML document',
        1 => 'WML: Wireless Markup Language',
      ),
      'e' =>
      array (
        0 => 'wml',
      ),
    ),
    'text/vnd.wap.wmlscript' =>
    array (
      'desc' =>
      array (
        0 => 'WMLScript program',
      ),
      'e' =>
      array (
        0 => 'wmls',
      ),
    ),
    'text/vtt' =>
    array (
      'desc' =>
      array (
        0 => 'WebVTT subtitles',
        1 => 'VTT: Video Text Tracks',
      ),
      'e' =>
      array (
        0 => 'vtt',
      ),
    ),
    'text/x-adasrc' =>
    array (
      'desc' =>
      array (
        0 => 'Ada source code',
      ),
      'e' =>
      array (
        0 => 'adb',
        1 => 'ads',
      ),
    ),
    'text/x-asm' =>
    array (
      'desc' =>
      array (
        0 => 'Assembly code',
      ),
      'e' =>
      array (
        0 => 's',
        1 => 'asm',
      ),
    ),
    'text/x-awk' =>
    array (
      'desc' =>
      array (
        0 => 'AWK script',
        1 => 'AWK: [Alfred Vaino] Aho, [Peter Jay] Weinberger and [Brian Wilson] Kernighan [language]',
      ),
      'e' =>
      array (
        0 => 'awk',
      ),
    ),
    'text/x-basic' =>
    array (
      'desc' =>
      array (
        0 => 'BASIC program',
      ),
      'e' =>
      array (
        0 => 'bas',
      ),
    ),
    'text/x-bibtex' =>
    array (
      'desc' =>
      array (
        0 => 'BibTeX document',
      ),
      'e' =>
      array (
        0 => 'bib',
      ),
    ),
    'text/x-bitbake' =>
    array (
      'desc' =>
      array (
        0 => 'BitBake build metadata',
      ),
      'e' =>
      array (
        0 => 'bbappend',
        1 => 'bbclass',
      ),
    ),
    'text/x-blueprint' =>
    array (
      'desc' =>
      array (
        0 => 'Blueprint source code',
      ),
      'e' =>
      array (
        0 => 'blp',
      ),
    ),
    'text/x-c++hdr' =>
    array (
      'desc' =>
      array (
        0 => 'C++ header',
      ),
      'e' =>
      array (
        0 => 'hh',
        1 => 'hp',
        2 => 'hpp',
        3 => 'h++',
        4 => 'hxx',
      ),
    ),
    'text/x-c++src' =>
    array (
      'desc' =>
      array (
        0 => 'C++ source code',
      ),
      'e' =>
      array (
        0 => 'cpp',
        1 => 'cxx',
        2 => 'cc',
        3 => 'c',
        4 => 'c++',
        5 => 'cppm',
        6 => 'ccm',
        7 => 'cxxm',
        8 => 'c++m',
        9 => 'ixx',
        10 => 'mxx',
      ),
    ),
    'text/x-chdr' =>
    array (
      'desc' =>
      array (
        0 => 'C header',
      ),
      'e' =>
      array (
        0 => 'h',
      ),
    ),
    'text/x-cmake' =>
    array (
      'desc' =>
      array (
        0 => 'CMake source code',
      ),
      'e' =>
      array (
        0 => 'cmake',
        1 => 'cmake.in',
      ),
    ),
    'text/x-cobol' =>
    array (
      'desc' =>
      array (
        0 => 'COBOL source code',
        1 => 'COBOL: COmmon Business Oriented Language',
      ),
      'e' =>
      array (
        0 => 'cbl',
        1 => 'cob',
      ),
    ),
    'text/x-common-lisp' =>
    array (
      'desc' =>
      array (
        0 => 'Common Lisp source code',
      ),
      'e' =>
      array (
        0 => 'asd',
        1 => 'fasl',
        2 => 'lisp',
        3 => 'ros',
      ),
    ),
    'text/x-component' =>
    array (
      'desc' =>
      array (
        0 => 'HTML component',
        1 => 'HTML: HyperText Markup Language',
      ),
      'e' =>
      array (
        0 => 'htc',
      ),
    ),
    'text/x-crystal' =>
    array (
      'a' =>
      array (
        0 => 'text/crystal',
      ),
      'desc' =>
      array (
        0 => 'Crystal source code',
      ),
      'e' =>
      array (
        0 => 'cr',
      ),
    ),
    'text/x-csh' =>
    array (
      'desc' =>
      array (
        0 => 'C shell script',
      ),
      'e' =>
      array (
        0 => 'csh',
      ),
    ),
    'text/x-csharp' =>
    array (
      'desc' =>
      array (
        0 => 'C# source code',
      ),
      'e' =>
      array (
        0 => 'cs',
      ),
    ),
    'text/x-csrc' =>
    array (
      'a' =>
      array (
        0 => 'text/x-c',
      ),
      'desc' =>
      array (
        0 => 'C source code',
      ),
      'e' =>
      array (
        0 => 'c',
        1 => 'dic',
      ),
    ),
    'text/x-cython' =>
    array (
      'desc' =>
      array (
        0 => 'Cython source code',
      ),
      'e' =>
      array (
        0 => 'pxd',
        1 => 'pxi',
        2 => 'pyx',
      ),
    ),
    'text/x-dbus-service' =>
    array (
      'desc' =>
      array (
        0 => 'D-Bus service file',
      ),
      'e' =>
      array (
        0 => 'service',
      ),
    ),
    'text/x-dcl' =>
    array (
      'desc' =>
      array (
        0 => 'DCL script',
        1 => 'DCL: Data Conversion Laboratory',
      ),
      'e' =>
      array (
        0 => 'dcl',
      ),
    ),
    'text/x-devicetree-binary' =>
    array (
      'desc' =>
      array (
        0 => 'Flattened Devicetree',
        1 => 'DTB: Device Tree Binary',
      ),
      'e' =>
      array (
        0 => 'dtb',
      ),
    ),
    'text/x-devicetree-source' =>
    array (
      'desc' =>
      array (
        0 => 'Devicetree source code',
        1 => 'DTS: Device Tree Source',
      ),
      'e' =>
      array (
        0 => 'dts',
        1 => 'dtsi',
      ),
    ),
    'text/x-dockerfile' =>
    array (
      'desc' =>
      array (
        0 => 'Docker container build file',
      ),
      'e' =>
      array (
        0 => 'dockerfile',
      ),
    ),
    'text/x-dockerignore' =>
    array (
      'desc' =>
      array (
        0 => 'Docker build context ignore patterns',
      ),
      'e' =>
      array (
        0 => 'dockerignore',
      ),
    ),
    'text/x-dsl' =>
    array (
      'desc' =>
      array (
        0 => 'DSSSL document',
        1 => 'DSSSL: Document Style Semantics and Specification Language',
      ),
      'e' =>
      array (
        0 => 'dsl',
      ),
    ),
    'text/x-dsrc' =>
    array (
      'desc' =>
      array (
        0 => 'D source code',
      ),
      'e' =>
      array (
        0 => 'd',
        1 => 'di',
      ),
    ),
    'text/x-eiffel' =>
    array (
      'desc' =>
      array (
        0 => 'Eiffel source code',
      ),
      'e' =>
      array (
        0 => 'e',
        1 => 'eif',
      ),
    ),
    'text/x-elixir' =>
    array (
      'desc' =>
      array (
        0 => 'Elixir source code',
      ),
      'e' =>
      array (
        0 => 'ex',
        1 => 'exs',
      ),
    ),
    'text/x-emacs-lisp' =>
    array (
      'desc' =>
      array (
        0 => 'Emacs Lisp source code',
      ),
      'e' =>
      array (
        0 => 'el',
      ),
    ),
    'text/x-erlang' =>
    array (
      'desc' =>
      array (
        0 => 'Erlang source code',
      ),
      'e' =>
      array (
        0 => 'erl',
      ),
    ),
    'text/x-flipper-subghz' =>
    array (
      'desc' =>
      array (
        0 => 'Flipper Zero Sub-GHz data',
      ),
      'e' =>
      array (
        0 => 'sub',
      ),
    ),
    'text/x-fortran' =>
    array (
      'desc' =>
      array (
        0 => 'Fortran source code',
      ),
      'e' =>
      array (
        0 => 'f',
        1 => 'for',
        2 => 'f77',
        3 => 'f90',
        4 => 'f03',
        5 => 'f08',
        6 => 'f95',
        7 => 'fi',
        8 => 'fii',
        9 => 'fpp',
        10 => 'ftn',
      ),
    ),
    'text/x-fxml+xml' =>
    array (
      'desc' =>
      array (
        0 => 'JavaFX interface document',
      ),
      'e' =>
      array (
        0 => 'fxml',
      ),
    ),
    'text/x-gawk' =>
    array (
      'desc' =>
      array (
        0 => 'GNU AWK script',
        1 => 'GNU AWK: GNU\'s Not Unix[\'s] [Alfred Vaino] Aho, [Peter Jay] Weinberger and [Brian Wilson] Kernighan [language]',
      ),
      'e' =>
      array (
        0 => 'awk',
      ),
    ),
    'text/x-gcode-gx' =>
    array (
      'desc' =>
      array (
        0 => 'G-code Extended file',
      ),
      'e' =>
      array (
        0 => 'gx',
      ),
    ),
    'text/x-genie' =>
    array (
      'desc' =>
      array (
        0 => 'Genie source code',
      ),
      'e' =>
      array (
        0 => 'gs',
      ),
    ),
    'text/x-gettext-translation' =>
    array (
      'a' =>
      array (
        0 => 'text/x-po',
        1 => 'application/x-gettext',
      ),
      'desc' =>
      array (
        0 => 'Translation file',
      ),
      'e' =>
      array (
        0 => 'po',
      ),
    ),
    'text/x-gettext-translation-template' =>
    array (
      'a' =>
      array (
        0 => 'text/x-pot',
      ),
      'desc' =>
      array (
        0 => 'Translation template',
      ),
      'e' =>
      array (
        0 => 'pot',
      ),
    ),
    'text/x-gherkin' =>
    array (
      'desc' =>
      array (
        0 => 'Gherkin document',
      ),
      'e' =>
      array (
        0 => 'feature',
      ),
    ),
    'text/x-gleam' =>
    array (
      'desc' =>
      array (
        0 => 'Gleam source code',
      ),
      'e' =>
      array (
        0 => 'gleam',
      ),
    ),
    'text/x-go' =>
    array (
      'desc' =>
      array (
        0 => 'Go source code',
      ),
      'e' =>
      array (
        0 => 'go',
      ),
    ),
    'text/x-google-video-pointer' =>
    array (
      'a' =>
      array (
        0 => 'text/google-video-pointer',
      ),
      'desc' =>
      array (
        0 => 'Google Video Pointer shortcut',
      ),
      'e' =>
      array (
        0 => 'gvp',
      ),
    ),
    'text/x-gradle' =>
    array (
      'desc' =>
      array (
        0 => 'Gradle script',
      ),
      'e' =>
      array (
        0 => 'gradle',
      ),
    ),
    'text/x-gradle-kts' =>
    array (
      'desc' =>
      array (
        0 => 'Kotlin Gradle script',
      ),
      'e' =>
      array (
        0 => 'gradle.kts',
      ),
    ),
    'text/x-groovy' =>
    array (
      'desc' =>
      array (
        0 => 'Groovy source code',
      ),
      'e' =>
      array (
        0 => 'groovy',
        1 => 'gvy',
        2 => 'gy',
        3 => 'gsh',
      ),
    ),
    'text/x-hare' =>
    array (
      'desc' =>
      array (
        0 => 'Hare source code',
      ),
      'e' =>
      array (
        0 => 'ha',
      ),
    ),
    'text/x-haskell' =>
    array (
      'desc' =>
      array (
        0 => 'Haskell source code',
      ),
      'e' =>
      array (
        0 => 'hs',
      ),
    ),
    'text/x-idl' =>
    array (
      'desc' =>
      array (
        0 => 'IDL document',
        1 => 'IDL: Interface Definition Language',
      ),
      'e' =>
      array (
        0 => 'idl',
      ),
    ),
    'text/x-imelody' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-imelody',
        1 => 'audio/imelody',
      ),
      'desc' =>
      array (
        0 => 'iMelody ringtone',
      ),
      'e' =>
      array (
        0 => 'imy',
        1 => 'ime',
      ),
    ),
    'text/x-iptables' =>
    array (
      'desc' =>
      array (
        0 => 'iptables configuration file',
      ),
      'e' =>
      array (
        0 => 'iptables',
      ),
    ),
    'text/x-java' =>
    array (
      'desc' =>
      array (
        0 => 'Java source code',
      ),
      'e' =>
      array (
        0 => 'java',
      ),
    ),
    'text/x-java-source' =>
    array (
      'e' =>
      array (
        0 => 'java',
      ),
    ),
    'text/x-kaitai-struct' =>
    array (
      'desc' =>
      array (
        0 => 'Kaitai Struct definition file',
      ),
      'e' =>
      array (
        0 => 'ksy',
      ),
    ),
    'text/x-kotlin' =>
    array (
      'desc' =>
      array (
        0 => 'Kotlin source code',
      ),
      'e' =>
      array (
        0 => 'kt',
      ),
    ),
    'text/x-ldif' =>
    array (
      'desc' =>
      array (
        0 => 'LDIF address book',
        1 => 'LDIF: LDAP Data Interchange Format',
      ),
      'e' =>
      array (
        0 => 'ldif',
      ),
    ),
    'text/x-lilypond' =>
    array (
      'desc' =>
      array (
        0 => 'Lilypond music sheet',
      ),
      'e' =>
      array (
        0 => 'ly',
      ),
    ),
    'text/x-literate-haskell' =>
    array (
      'desc' =>
      array (
        0 => 'LHS source code',
        1 => 'LHS: Literate Haskell source code',
      ),
      'e' =>
      array (
        0 => 'lhs',
      ),
    ),
    'text/x-log' =>
    array (
      'desc' =>
      array (
        0 => 'Application log',
      ),
      'e' =>
      array (
        0 => 'log',
      ),
    ),
    'text/x-lrc' =>
    array (
      'desc' =>
      array (
        0 => 'Song lyrics',
      ),
      'e' =>
      array (
        0 => 'lrc',
      ),
    ),
    'text/x-lua' =>
    array (
      'desc' =>
      array (
        0 => 'Lua script',
      ),
      'e' =>
      array (
        0 => 'lua',
      ),
    ),
    'text/x-makefile' =>
    array (
      'desc' =>
      array (
        0 => 'Makefile build file',
      ),
      'e' =>
      array (
        0 => 'mk',
        1 => 'mak',
      ),
    ),
    'text/x-matlab' =>
    array (
      'a' =>
      array (
        0 => 'text/x-octave',
      ),
      'desc' =>
      array (
        0 => 'MATLAB file',
      ),
      'e' =>
      array (
        0 => 'm',
      ),
    ),
    'text/x-microdvd' =>
    array (
      'desc' =>
      array (
        0 => 'MicroDVD subtitles',
      ),
      'e' =>
      array (
        0 => 'sub',
      ),
    ),
    'text/x-moc' =>
    array (
      'desc' =>
      array (
        0 => 'Qt MOC file',
        1 => 'Qt MOC: Qt Meta Object Compiler',
      ),
      'e' =>
      array (
        0 => 'moc',
      ),
    ),
    'text/x-modelica' =>
    array (
      'desc' =>
      array (
        0 => 'Modelica model',
      ),
      'e' =>
      array (
        0 => 'mo',
      ),
    ),
    'text/x-mof' =>
    array (
      'desc' =>
      array (
        0 => 'MOF file',
        1 => 'MOF: Windows Managed Object File',
      ),
      'e' =>
      array (
        0 => 'mof',
      ),
    ),
    'text/x-mpl2' =>
    array (
      'desc' =>
      array (
        0 => 'MPL2 subtitles',
      ),
      'e' =>
      array (
        0 => 'mpl',
      ),
    ),
    'text/x-mpsub' =>
    array (
      'desc' =>
      array (
        0 => 'MPlayer subtitles',
      ),
      'e' =>
      array (
        0 => 'sub',
      ),
    ),
    'text/x-mrml' =>
    array (
      'desc' =>
      array (
        0 => 'MRML playlist',
        1 => 'MRML: Multimedia Retrieval Markup Language',
      ),
      'e' =>
      array (
        0 => 'mrml',
        1 => 'mrl',
      ),
    ),
    'text/x-ms-regedit' =>
    array (
      'desc' =>
      array (
        0 => 'Windows Registry extract',
      ),
      'e' =>
      array (
        0 => 'reg',
      ),
    ),
    'text/x-ms-visualstudio.project' =>
    array (
      'desc' =>
      array (
        0 => 'Visual Studio Project',
      ),
      'e' =>
      array (
        0 => 'dsp',
      ),
    ),
    'text/x-ms-visualstudio.workspace' =>
    array (
      'desc' =>
      array (
        0 => 'Visual Studio Workspace',
      ),
      'e' =>
      array (
        0 => 'dsw',
      ),
    ),
    'text/x-mup' =>
    array (
      'desc' =>
      array (
        0 => 'Mup musical composition document',
      ),
      'e' =>
      array (
        0 => 'mup',
        1 => 'not',
      ),
    ),
    'text/x-nawk' =>
    array (
      'desc' =>
      array (
        0 => 'New (BWK) AWK script',
        1 => 'New (BWK) AWK: New (Brian Wilson Kernighan) [Alfred Vaino] Aho, [Peter Jay] Weinberger and [Brian Wilson] Kernighan [language]',
      ),
      'e' =>
      array (
        0 => 'awk',
      ),
    ),
    'text/x-nfo' =>
    array (
      'desc' =>
      array (
        0 => 'NFO document',
        1 => 'NFO: iNFOrmation',
      ),
      'e' =>
      array (
        0 => 'nfo',
      ),
    ),
    'text/x-nim' =>
    array (
      'desc' =>
      array (
        0 => 'Nim source code',
      ),
      'e' =>
      array (
        0 => 'nim',
      ),
    ),
    'text/x-nimscript' =>
    array (
      'desc' =>
      array (
        0 => 'Nimscript source code',
      ),
      'e' =>
      array (
        0 => 'nims',
        1 => 'nimble',
      ),
    ),
    'text/x-nix' =>
    array (
      'desc' =>
      array (
        0 => 'Nix source code',
      ),
      'e' =>
      array (
        0 => 'nix',
      ),
    ),
    'text/x-nsis' =>
    array (
      'desc' =>
      array (
        0 => 'NSIS Script',
        1 => 'NSIS: Nullsoft Scriptable Install System',
      ),
      'e' =>
      array (
        0 => 'nsi',
        1 => 'nsh',
      ),
    ),
    'text/x-objc++src' =>
    array (
      'desc' =>
      array (
        0 => 'Objective-C++ source code',
      ),
      'e' =>
      array (
        0 => 'mm',
      ),
    ),
    'text/x-objcsrc' =>
    array (
      'desc' =>
      array (
        0 => 'Objective-C source code',
      ),
      'e' =>
      array (
        0 => 'm',
      ),
    ),
    'text/x-ocaml' =>
    array (
      'desc' =>
      array (
        0 => 'OCaml source code',
      ),
      'e' =>
      array (
        0 => 'ml',
        1 => 'mli',
      ),
    ),
    'text/x-ocl' =>
    array (
      'desc' =>
      array (
        0 => 'OCL file',
        1 => 'OCL: Object Constraint Language',
      ),
      'e' =>
      array (
        0 => 'ocl',
      ),
    ),
    'text/x-ooc' =>
    array (
      'desc' =>
      array (
        0 => 'OOC source code',
        1 => 'OOC: Out Of Class',
      ),
      'e' =>
      array (
        0 => 'ooc',
      ),
    ),
    'text/x-opencl-c++src' =>
    array (
      'desc' =>
      array (
        0 => 'C++ for OpenCL source code',
        1 => 'OpenCL: Open Computing Language',
      ),
      'e' =>
      array (
        0 => 'clcpp',
      ),
    ),
    'text/x-opencl-csrc' =>
    array (
      'a' =>
      array (
        0 => 'text/x-opencl-src',
      ),
      'desc' =>
      array (
        0 => 'OpenCL C source code',
        1 => 'OpenCL: Open Computing Language',
      ),
      'e' =>
      array (
        0 => 'cl',
      ),
    ),
    'text/x-opml+xml' =>
    array (
      'a' =>
      array (
        0 => 'text/x-opml',
      ),
      'desc' =>
      array (
        0 => 'OPML syndication feed',
        1 => 'OPML: Outline Processor Markup Language',
      ),
      'e' =>
      array (
        0 => 'opml',
      ),
    ),
    'text/x-pascal' =>
    array (
      'desc' =>
      array (
        0 => 'Pascal source code',
      ),
      'e' =>
      array (
        0 => 'p',
        1 => 'pas',
      ),
    ),
    'text/x-patch' =>
    array (
      'a' =>
      array (
        0 => 'text/x-diff',
      ),
      'desc' =>
      array (
        0 => 'Differences between files',
      ),
      'e' =>
      array (
        0 => 'diff',
        1 => 'patch',
      ),
    ),
    'text/x-perl6' =>
    array (
      'a' =>
      array (
        0 => 'application/x-perl6',
      ),
      'desc' =>
      array (
        0 => 'Raku source code',
      ),
      'e' =>
      array (
        0 => 'raku',
        1 => 'rakumod',
        2 => 'rakutest',
        3 => 'rakudoc',
        4 => 'p6',
        5 => 'pl6',
        6 => 'pm6',
        7 => 'pod6',
      ),
    ),
    'text/x-protobuf-text' =>
    array (
      'a' =>
      array (
        0 => 'application/x-protobuf-text',
      ),
      'desc' =>
      array (
        0 => 'Protocol Buffers Text Format message',
      ),
      'e' =>
      array (
        0 => 'txtpb',
        1 => 'textproto',
        2 => 'pbtxt',
        3 => 'textpb',
      ),
    ),
    'text/x-pvs-studio-config' =>
    array (
      'desc' =>
      array (
        0 => 'PVS-Studio diagnostic configuration',
      ),
      'e' =>
      array (
        0 => 'pvsconfig',
      ),
    ),
    'text/x-python' =>
    array (
      'desc' =>
      array (
        0 => 'Python script',
      ),
      'e' =>
      array (
        0 => 'py',
        1 => 'wsgi',
      ),
    ),
    'text/x-python2' =>
    array (
      'desc' =>
      array (
        0 => 'Python 2 script',
      ),
      'e' =>
      array (
        0 => 'py',
        1 => 'py2',
      ),
    ),
    'text/x-python3' =>
    array (
      'desc' =>
      array (
        0 => 'Python 3 script',
      ),
      'e' =>
      array (
        0 => 'py',
        1 => 'py3',
        2 => 'pyi',
      ),
    ),
    'text/x-qml' =>
    array (
      'desc' =>
      array (
        0 => 'Qt Markup Language file',
      ),
      'e' =>
      array (
        0 => 'qml',
        1 => 'qmltypes',
        2 => 'qmlproject',
      ),
    ),
    'text/x-r' =>
    array (
      'a' =>
      array (
        0 => 'text/x-rsrc',
        1 => 'text/x-r-source',
      ),
      'desc' =>
      array (
        0 => 'R script',
      ),
      'e' =>
      array (
        0 => 'r',
      ),
    ),
    'text/x-reject' =>
    array (
      'a' =>
      array (
        0 => 'application/x-reject',
      ),
      'desc' =>
      array (
        0 => 'Rejected patch',
      ),
      'e' =>
      array (
        0 => 'rej',
      ),
    ),
    'text/x-rpm-spec' =>
    array (
      'desc' =>
      array (
        0 => 'RPM spec file',
        1 => 'RPM: Red Hat Package Manager',
      ),
      'e' =>
      array (
        0 => 'spec',
      ),
    ),
    'text/x-sagemath' =>
    array (
      'desc' =>
      array (
        0 => 'SageMath script',
      ),
      'e' =>
      array (
        0 => 'sage',
      ),
    ),
    'text/x-sass' =>
    array (
      'desc' =>
      array (
        0 => 'Sass CSS pre-processor file',
        1 => 'Sass: Syntactically Awesome Style Sheets',
      ),
      'e' =>
      array (
        0 => 'sass',
      ),
    ),
    'text/x-scala' =>
    array (
      'desc' =>
      array (
        0 => 'Scala source code',
      ),
      'e' =>
      array (
        0 => 'scala',
        1 => 'sc',
      ),
    ),
    'text/x-scheme' =>
    array (
      'desc' =>
      array (
        0 => 'Scheme source code',
      ),
      'e' =>
      array (
        0 => 'scm',
        1 => 'ss',
      ),
    ),
    'text/x-scss' =>
    array (
      'desc' =>
      array (
        0 => 'SCSS pre-processor file',
        1 => 'SCSS: Sassy CSS',
      ),
      'e' =>
      array (
        0 => 'scss',
      ),
    ),
    'text/x-sed' =>
    array (
      'desc' =>
      array (
        0 => 'sed script',
        1 => 'SED: Stream EDitor',
      ),
      'e' =>
      array (
        0 => 'sed',
      ),
    ),
    'text/x-server-parsed-html' =>
    array (
      'a' =>
      array (
        0 => 'text/x-server-parsed-html3',
      ),
      'desc' =>
      array (
        0 => 'HTML document with server-side includes',
        1 => 'HTML: HyperText Markup Language',
      ),
      'e' =>
      array (
        0 => 'shtml',
      ),
    ),
    'text/x-setext' =>
    array (
      'desc' =>
      array (
        0 => 'Setext document',
      ),
      'e' =>
      array (
        0 => 'etx',
      ),
    ),
    'text/x-sfv' =>
    array (
      'e' =>
      array (
        0 => 'sfv',
      ),
    ),
    'text/x-shellscript' =>
    array (
      'a' =>
      array (
        0 => 'application/x-shellscript',
        1 => 'text/x-sh',
      ),
      'desc' =>
      array (
        0 => 'Shell script',
      ),
      'e' =>
      array (
        0 => 'sh',
      ),
    ),
    'text/x-ssa' =>
    array (
      'desc' =>
      array (
        0 => 'SSA subtitles',
        1 => 'SSA: SubStation Alpha',
      ),
      'e' =>
      array (
        0 => 'ssa',
        1 => 'ass',
      ),
    ),
    'text/x-ssh-public-key' =>
    array (
      'desc' =>
      array (
        0 => 'OpenSSH public key',
      ),
      'e' =>
      array (
        0 => 'pub',
      ),
    ),
    'text/x-subviewer' =>
    array (
      'desc' =>
      array (
        0 => 'SubViewer subtitles',
      ),
      'e' =>
      array (
        0 => 'sub',
      ),
    ),
    'text/x-svhdr' =>
    array (
      'desc' =>
      array (
        0 => 'SystemVerilog header',
      ),
      'e' =>
      array (
        0 => 'svh',
      ),
    ),
    'text/x-svsrc' =>
    array (
      'desc' =>
      array (
        0 => 'SystemVerilog source code',
      ),
      'e' =>
      array (
        0 => 'sv',
      ),
    ),
    'text/x-swift' =>
    array (
      'desc' =>
      array (
        0 => 'Swift source code',
      ),
      'e' =>
      array (
        0 => 'swift',
      ),
    ),
    'text/x-systemd-unit' =>
    array (
      'desc' =>
      array (
        0 => 'Systemd unit file',
      ),
      'e' =>
      array (
        0 => 'automount',
        1 => 'device',
        2 => 'mount',
        3 => 'path',
        4 => 'scope',
        5 => 'service',
        6 => 'slice',
        7 => 'socket',
        8 => 'swap',
        9 => 'target',
        10 => 'timer',
      ),
    ),
    'text/x-tablegen' =>
    array (
      'desc' =>
      array (
        0 => 'TableGen source code',
      ),
      'e' =>
      array (
        0 => 'td',
      ),
    ),
    'text/x-tex' =>
    array (
      'a' =>
      array (
        0 => 'application/x-tex',
      ),
      'desc' =>
      array (
        0 => 'TeX document',
      ),
      'e' =>
      array (
        0 => 'tex',
        1 => 'ltx',
        2 => 'sty',
        3 => 'cls',
        4 => 'dtx',
        5 => 'ins',
        6 => 'latex',
      ),
    ),
    'text/x-troff-me' =>
    array (
      'desc' =>
      array (
        0 => 'Troff ME input document',
      ),
      'e' =>
      array (
        0 => 'me',
      ),
    ),
    'text/x-troff-mm' =>
    array (
      'desc' =>
      array (
        0 => 'Troff MM input document',
      ),
      'e' =>
      array (
        0 => 'mm',
      ),
    ),
    'text/x-troff-ms' =>
    array (
      'desc' =>
      array (
        0 => 'Troff MS input document',
      ),
      'e' =>
      array (
        0 => 'ms',
      ),
    ),
    'text/x-twig' =>
    array (
      'desc' =>
      array (
        0 => 'Twig template',
      ),
      'e' =>
      array (
        0 => 'twig',
      ),
    ),
    'text/x-txt2tags' =>
    array (
      'desc' =>
      array (
        0 => 'txt2tags document',
      ),
      'e' =>
      array (
        0 => 't2t',
      ),
    ),
    'text/x-uil' =>
    array (
      'desc' =>
      array (
        0 => 'X-Motif UIL table',
      ),
      'e' =>
      array (
        0 => 'uil',
      ),
    ),
    'text/x-uuencode' =>
    array (
      'a' =>
      array (
        0 => 'zz-application/zz-winassoc-uu',
      ),
      'desc' =>
      array (
        0 => 'uuencoded file',
      ),
      'e' =>
      array (
        0 => 'uu',
        1 => 'uue',
      ),
    ),
    'text/x-vala' =>
    array (
      'desc' =>
      array (
        0 => 'Vala source code',
      ),
      'e' =>
      array (
        0 => 'vala',
        1 => 'vapi',
      ),
    ),
    'text/x-vb' =>
    array (
      'desc' =>
      array (
        0 => 'Visual Basic .NET source code',
      ),
      'e' =>
      array (
        0 => 'vb',
      ),
    ),
    'text/x-verilog' =>
    array (
      'desc' =>
      array (
        0 => 'Verilog source code',
      ),
      'e' =>
      array (
        0 => 'v',
      ),
    ),
    'text/x-vhdl' =>
    array (
      'desc' =>
      array (
        0 => 'VHDL source code',
        1 => 'VHDL: Very-High-Speed Integrated Circuit Hardware Description Language',
      ),
      'e' =>
      array (
        0 => 'vhd',
        1 => 'vhdl',
      ),
    ),
    'text/x-xmi' =>
    array (
      'desc' =>
      array (
        0 => 'XMI file',
        1 => 'XMI: XML Metadata Interchange',
      ),
      'e' =>
      array (
        0 => 'xmi',
      ),
    ),
    'text/x-xslfo' =>
    array (
      'desc' =>
      array (
        0 => 'XSL FO file',
        1 => 'XSL FO: XSL Formatting Objects',
      ),
      'e' =>
      array (
        0 => 'fo',
        1 => 'xslfo',
      ),
    ),
    'text/x-zig' =>
    array (
      'desc' =>
      array (
        0 => 'Zig source code',
      ),
      'e' =>
      array (
        0 => 'zig',
      ),
    ),
    'text/x.gcode' =>
    array (
      'desc' =>
      array (
        0 => 'G-code file',
      ),
      'e' =>
      array (
        0 => 'gcode',
      ),
    ),
    'video/3gpp' =>
    array (
      'a' =>
      array (
        0 => 'video/3gp',
        1 => 'audio/3gpp',
        2 => 'video/3gpp-encrypted',
        3 => 'audio/3gpp-encrypted',
        4 => 'audio/x-rn-3gpp-amr',
        5 => 'audio/x-rn-3gpp-amr-encrypted',
        6 => 'audio/x-rn-3gpp-amr-wb',
        7 => 'audio/x-rn-3gpp-amr-wb-encrypted',
      ),
      'desc' =>
      array (
        0 => '3GPP multimedia file',
        1 => '3GPP: 3rd Generation Partnership Project',
      ),
      'e' =>
      array (
        0 => '3gp',
        1 => '3gpp',
        2 => '3ga',
      ),
    ),
    'video/3gpp2' =>
    array (
      'a' =>
      array (
        0 => 'audio/3gpp2',
      ),
      'desc' =>
      array (
        0 => '3GPP2 multimedia file',
        1 => '3GPP2: 3rd Generation Partnership Project 2',
      ),
      'e' =>
      array (
        0 => '3g2',
        1 => '3gp2',
        2 => '3gpp2',
      ),
    ),
    'video/annodex' =>
    array (
      'a' =>
      array (
        0 => 'video/x-annodex',
      ),
      'desc' =>
      array (
        0 => 'Annodex video',
      ),
      'e' =>
      array (
        0 => 'axv',
      ),
    ),
    'video/dv' =>
    array (
      'desc' =>
      array (
        0 => 'DV video',
        1 => 'DV: Digital Video',
      ),
      'e' =>
      array (
        0 => 'dv',
      ),
    ),
    'video/h261' =>
    array (
      'e' =>
      array (
        0 => 'h261',
      ),
    ),
    'video/h263' =>
    array (
      'e' =>
      array (
        0 => 'h263',
      ),
    ),
    'video/h264' =>
    array (
      'e' =>
      array (
        0 => 'h264',
      ),
    ),
    'video/jpeg' =>
    array (
      'e' =>
      array (
        0 => 'jpgv',
      ),
    ),
    'video/jpm' =>
    array (
      'e' =>
      array (
        0 => 'jpm',
        1 => 'jpgm',
      ),
    ),
    'video/matroska' =>
    array (
      'desc' =>
      array (
        0 => 'Matroska video',
      ),
      'e' =>
      array (
        0 => 'mkv',
      ),
    ),
    'video/matroska-3d' =>
    array (
      'a' =>
      array (
        0 => 'video/x-matroska-3d',
      ),
      'desc' =>
      array (
        0 => 'Matroska 3D video',
      ),
      'e' =>
      array (
        0 => 'mk3d',
      ),
    ),
    'video/mj2' =>
    array (
      'desc' =>
      array (
        0 => 'JPEG-2000 MJ2 video',
        1 => 'MJ2: Motion JPEG-2000',
      ),
      'e' =>
      array (
        0 => 'mj2',
        1 => 'mjp2',
      ),
    ),
    'video/mp2t' =>
    array (
      'desc' =>
      array (
        0 => 'MPEG-2 transport stream',
        1 => 'MPEG-2 TS: Moving Picture Experts Group 2 Transport Stream',
      ),
      'e' =>
      array (
        0 => 'ts',
        1 => 'm2t',
        2 => 'm2ts',
        3 => 'mts',
        4 => 'cpi',
        5 => 'clpi',
        6 => 'mpl',
        7 => 'mpls',
        8 => 'bdm',
        9 => 'bdmv',
      ),
    ),
    'video/mp4' =>
    array (
      'a' =>
      array (
        0 => 'video/mp4v-es',
        1 => 'video/x-m4v',
      ),
      'desc' =>
      array (
        0 => 'MPEG-4 video',
      ),
      'e' =>
      array (
        0 => 'mp4',
        1 => 'mp4v',
        2 => 'mpg4',
        3 => 'm4v',
        4 => 'f4v',
        5 => 'lrv',
        6 => 'lrf',
      ),
    ),
    'video/mpeg' =>
    array (
      'a' =>
      array (
        0 => 'video/x-mpeg',
        1 => 'video/mpeg-system',
        2 => 'video/x-mpeg-system',
        3 => 'video/x-mpeg2',
      ),
      'desc' =>
      array (
        0 => 'MPEG video',
        1 => 'MPEG: Moving Picture Experts Group',
      ),
      'e' =>
      array (
        0 => 'mpeg',
        1 => 'mpg',
        2 => 'mpe',
        3 => 'm1v',
        4 => 'm2v',
        5 => 'mp2',
        6 => 'vob',
      ),
    ),
    'video/ogg' =>
    array (
      'a' =>
      array (
        0 => 'video/x-ogg',
      ),
      'desc' =>
      array (
        0 => 'Ogg video',
      ),
      'e' =>
      array (
        0 => 'ogv',
        1 => 'ogg',
      ),
    ),
    'video/quicktime' =>
    array (
      'desc' =>
      array (
        0 => 'QuickTime video',
      ),
      'e' =>
      array (
        0 => 'qt',
        1 => 'mov',
        2 => 'moov',
        3 => 'qtvr',
      ),
    ),
    'video/vnd.avi' =>
    array (
      'a' =>
      array (
        0 => 'video/x-avi',
        1 => 'video/avi',
        2 => 'video/divx',
        3 => 'video/msvideo',
        4 => 'video/vnd.divx',
        5 => 'video/x-msvideo',
      ),
      'desc' =>
      array (
        0 => 'AVI video',
        1 => 'AVI: Audio Video Interleave',
      ),
      'e' =>
      array (
        0 => 'avi',
        1 => 'avf',
        2 => 'divx',
      ),
    ),
    'video/vnd.dece.hd' =>
    array (
      'e' =>
      array (
        0 => 'uvh',
        1 => 'uvvh',
      ),
    ),
    'video/vnd.dece.mobile' =>
    array (
      'e' =>
      array (
        0 => 'uvm',
        1 => 'uvvm',
      ),
    ),
    'video/vnd.dece.pd' =>
    array (
      'e' =>
      array (
        0 => 'uvp',
        1 => 'uvvp',
      ),
    ),
    'video/vnd.dece.sd' =>
    array (
      'e' =>
      array (
        0 => 'uvs',
        1 => 'uvvs',
      ),
    ),
    'video/vnd.dece.video' =>
    array (
      'e' =>
      array (
        0 => 'uvv',
        1 => 'uvvv',
      ),
    ),
    'video/vnd.dvb.file' =>
    array (
      'e' =>
      array (
        0 => 'dvb',
      ),
    ),
    'video/vnd.fvt' =>
    array (
      'e' =>
      array (
        0 => 'fvt',
      ),
    ),
    'video/vnd.mpegurl' =>
    array (
      'a' =>
      array (
        0 => 'video/x-mpegurl',
      ),
      'desc' =>
      array (
        0 => 'Video playlist',
      ),
      'e' =>
      array (
        0 => 'mxu',
        1 => 'm4u',
        2 => 'm1u',
      ),
    ),
    'video/vnd.ms-playready.media.pyv' =>
    array (
      'e' =>
      array (
        0 => 'pyv',
      ),
    ),
    'video/vnd.radgamettools.bink' =>
    array (
      'desc' =>
      array (
        0 => 'Bink Video',
      ),
      'e' =>
      array (
        0 => 'bik',
        1 => 'bk2',
      ),
    ),
    'video/vnd.radgamettools.smacker' =>
    array (
      'desc' =>
      array (
        0 => 'Smacker Video',
      ),
      'e' =>
      array (
        0 => 'smk',
      ),
    ),
    'video/vnd.rn-realvideo' =>
    array (
      'a' =>
      array (
        0 => 'video/x-real-video',
      ),
      'desc' =>
      array (
        0 => 'RealVideo document',
      ),
      'e' =>
      array (
        0 => 'rv',
        1 => 'rvx',
      ),
    ),
    'video/vnd.uvvu.mp4' =>
    array (
      'e' =>
      array (
        0 => 'uvu',
        1 => 'uvvu',
      ),
    ),
    'video/vnd.vivo' =>
    array (
      'a' =>
      array (
        0 => 'video/vivo',
      ),
      'desc' =>
      array (
        0 => 'Vivo video',
      ),
      'e' =>
      array (
        0 => 'viv',
        1 => 'vivo',
      ),
    ),
    'video/vnd.youtube.yt' =>
    array (
      'a' =>
      array (
        0 => 'application/vnd.youtube.yt',
      ),
      'desc' =>
      array (
        0 => 'YouTube media archive',
      ),
      'e' =>
      array (
        0 => 'yt',
      ),
    ),
    'video/webm' =>
    array (
      'desc' =>
      array (
        0 => 'WebM video',
      ),
      'e' =>
      array (
        0 => 'webm',
      ),
    ),
    'video/x-anim' =>
    array (
      'desc' =>
      array (
        0 => 'ANIM animation',
      ),
      'e' =>
      array (
        0 => 'anim1',
        1 => 'anim2',
        2 => 'anim3',
        3 => 'anim4',
        4 => 'anim5',
        5 => 'anim6',
        6 => 'anim7',
        7 => 'anim8',
        8 => 'anim9',
        9 => 'animj',
      ),
    ),
    'video/x-f4v' =>
    array (
      'e' =>
      array (
        0 => 'f4v',
      ),
    ),
    'video/x-flic' =>
    array (
      'a' =>
      array (
        0 => 'video/fli',
        1 => 'video/x-fli',
        2 => 'video/x-flc',
      ),
      'desc' =>
      array (
        0 => 'FLIC animation',
      ),
      'e' =>
      array (
        0 => 'fli',
        1 => 'flc',
      ),
    ),
    'video/x-flv' =>
    array (
      'a' =>
      array (
        0 => 'application/x-flash-video',
        1 => 'flv-application/octet-stream',
        2 => 'video/flv',
      ),
      'desc' =>
      array (
        0 => 'Flash video',
      ),
      'e' =>
      array (
        0 => 'flv',
      ),
    ),
    'video/x-javafx' =>
    array (
      'desc' =>
      array (
        0 => 'JavaFX video',
      ),
      'e' =>
      array (
        0 => 'fxm',
      ),
    ),
    'video/x-matroska' =>
    array (
      'e' =>
      array (
        0 => 'mkv',
        1 => 'mk3d',
        2 => 'mks',
      ),
    ),
    'video/x-mjpeg' =>
    array (
      'desc' =>
      array (
        0 => 'MJPEG video stream',
        1 => 'MJPEG: Motion JPEG',
      ),
      'e' =>
      array (
        0 => 'mjpeg',
        1 => 'mjpg',
      ),
    ),
    'video/x-mng' =>
    array (
      'desc' =>
      array (
        0 => 'MNG animation',
        1 => 'MNG: Multiple-Image Network Graphics',
      ),
      'e' =>
      array (
        0 => 'mng',
      ),
    ),
    'video/x-ms-vob' =>
    array (
      'e' =>
      array (
        0 => 'vob',
      ),
    ),
    'video/x-ms-wmv' =>
    array (
      'desc' =>
      array (
        0 => 'Windows Media video',
      ),
      'e' =>
      array (
        0 => 'wmv',
      ),
    ),
    'video/x-ms-wvx' =>
    array (
      'a' =>
      array (
        0 => 'audio/x-ms-wvx',
      ),
      'desc' =>
      array (
        0 => 'Microsoft WVX playlist',
      ),
      'e' =>
      array (
        0 => 'wvx',
      ),
    ),
    'video/x-nsv' =>
    array (
      'desc' =>
      array (
        0 => 'NullSoft video',
      ),
      'e' =>
      array (
        0 => 'nsv',
      ),
    ),
    'video/x-ogm+ogg' =>
    array (
      'a' =>
      array (
        0 => 'video/x-ogm',
      ),
      'desc' =>
      array (
        0 => 'OGM video',
      ),
      'e' =>
      array (
        0 => 'ogm',
      ),
    ),
    'video/x-sgi-movie' =>
    array (
      'desc' =>
      array (
        0 => 'SGI video',
      ),
      'e' =>
      array (
        0 => 'movie',
      ),
    ),
    'video/x-smv' =>
    array (
      'e' =>
      array (
        0 => 'smv',
      ),
    ),
    'video/x-theora+ogg' =>
    array (
      'a' =>
      array (
        0 => 'video/x-theora',
      ),
      'desc' =>
      array (
        0 => 'Ogg Theora video',
      ),
      'e' =>
      array (
        0 => 'ogg',
      ),
    ),
    'x-conference/x-cooltalk' =>
    array (
      'e' =>
      array (
        0 => 'ice',
      ),
    ),
    'x-epoc/x-sisx-app' =>
    array (
      'desc' =>
      array (
        0 => 'SISX package',
        1 => 'SIS: Symbian Installation File',
      ),
      'e' =>
      array (
        0 => 'sisx',
      ),
    ),
  ),
  'e' =>
  array (
    123 =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    '32x' =>
    array (
      't' =>
      array (
        0 => 'application/x-genesis-32x-rom',
      ),
    ),
    386 =>
    array (
      't' =>
      array (
        0 => 'application/x-lx-executable',
      ),
    ),
    '3dml' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.in3d.3dml',
      ),
    ),
    '3ds' =>
    array (
      't' =>
      array (
        0 => 'image/x-3ds',
        1 => 'application/x-nintendo-3ds-rom',
      ),
    ),
    '3dsx' =>
    array (
      't' =>
      array (
        0 => 'application/x-nintendo-3ds-executable',
      ),
    ),
    '3fr' =>
    array (
      't' =>
      array (
        0 => 'image/x-hasselblad-3fr',
      ),
    ),
    '3g2' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp2',
      ),
    ),
    '3ga' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    '3gp' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    '3gp2' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp2',
      ),
    ),
    '3gpp' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    '3gpp2' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp2',
      ),
    ),
    '3mf' =>
    array (
      't' =>
      array (
        0 => 'model/3mf',
      ),
    ),
    602 =>
    array (
      't' =>
      array (
        0 => 'application/x-t602',
      ),
    ),
    669 =>
    array (
      't' =>
      array (
        0 => 'audio/x-669',
      ),
    ),
    '68k' =>
    array (
      't' =>
      array (
        0 => 'application/x-genesis-rom',
      ),
    ),
    '7z' =>
    array (
      't' =>
      array (
        0 => 'application/x-7z-compressed',
      ),
    ),
    '7z.001' =>
    array (
      't' =>
      array (
        0 => 'application/x-7z-compressed',
      ),
    ),
    '8o' =>
    array (
      't' =>
      array (
        0 => 'application/x-chip8-octo-source',
      ),
    ),
    'a' =>
    array (
      't' =>
      array (
        0 => 'application/x-archive',
      ),
    ),
    'a26' =>
    array (
      't' =>
      array (
        0 => 'application/x-atari-2600-rom',
      ),
    ),
    'a52' =>
    array (
      't' =>
      array (
        0 => 'application/x-atari-5200-rom',
      ),
    ),
    'a78' =>
    array (
      't' =>
      array (
        0 => 'application/x-atari-7800-rom',
      ),
    ),
    'aa' =>
    array (
      't' =>
      array (
        0 => 'audio/x-pn-audibleaudio',
      ),
    ),
    'aab' =>
    array (
      't' =>
      array (
        0 => 'application/x-authorware-bin',
        1 => 'application/vnd.android.app-bundle',
      ),
    ),
    'aac' =>
    array (
      't' =>
      array (
        0 => 'audio/aac',
      ),
    ),
    'aam' =>
    array (
      't' =>
      array (
        0 => 'application/x-authorware-map',
      ),
    ),
    'aas' =>
    array (
      't' =>
      array (
        0 => 'application/x-authorware-seg',
      ),
    ),
    'aax' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.audible.aax',
      ),
    ),
    'aaxc' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.audible.aaxc',
      ),
    ),
    'abw' =>
    array (
      't' =>
      array (
        0 => 'application/x-abiword',
      ),
    ),
    'abw.crashed' =>
    array (
      't' =>
      array (
        0 => 'application/x-abiword',
      ),
    ),
    'abw.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-abiword',
      ),
    ),
    'ac' =>
    array (
      't' =>
      array (
        0 => 'application/pkix-attr-cert',
      ),
    ),
    'ac3' =>
    array (
      't' =>
      array (
        0 => 'audio/ac3',
      ),
    ),
    'acc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.americandynamics.acc',
      ),
    ),
    'ace' =>
    array (
      't' =>
      array (
        0 => 'application/x-ace-compressed',
        1 => 'application/x-ace',
      ),
    ),
    'acu' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.acucobol',
      ),
    ),
    'acutc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.acucorp',
      ),
    ),
    'adb' =>
    array (
      't' =>
      array (
        0 => 'text/x-adasrc',
      ),
    ),
    'adf' =>
    array (
      't' =>
      array (
        0 => 'application/x-amiga-disk-format',
      ),
    ),
    'adp' =>
    array (
      't' =>
      array (
        0 => 'audio/adpcm',
      ),
    ),
    'ads' =>
    array (
      't' =>
      array (
        0 => 'text/x-adasrc',
      ),
    ),
    'adts' =>
    array (
      't' =>
      array (
        0 => 'audio/aac',
      ),
    ),
    'aep' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.audiograph',
      ),
    ),
    'afm' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-type1',
        1 => 'application/x-font-afm',
      ),
    ),
    'afp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ibm.modcap',
      ),
    ),
    'ag' =>
    array (
      't' =>
      array (
        0 => 'image/x-applix-graphics',
      ),
    ),
    'agb' =>
    array (
      't' =>
      array (
        0 => 'application/x-gba-rom',
      ),
    ),
    'ahead' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ahead.space',
      ),
    ),
    'ai' =>
    array (
      't' =>
      array (
        0 => 'application/postscript',
        1 => 'application/illustrator',
      ),
    ),
    'aif' =>
    array (
      't' =>
      array (
        0 => 'audio/x-aiff',
      ),
    ),
    'aifc' =>
    array (
      't' =>
      array (
        0 => 'audio/x-aiff',
        1 => 'audio/x-aifc',
      ),
    ),
    'aiff' =>
    array (
      't' =>
      array (
        0 => 'audio/x-aiff',
      ),
    ),
    'aiffc' =>
    array (
      't' =>
      array (
        0 => 'audio/x-aifc',
      ),
    ),
    'air' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.air-application-installer-package+zip',
      ),
    ),
    'ait' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dvb.ait',
      ),
    ),
    'al' =>
    array (
      't' =>
      array (
        0 => 'application/x-perl',
      ),
    ),
    'alz' =>
    array (
      't' =>
      array (
        0 => 'application/x-alz',
      ),
    ),
    'amf' =>
    array (
      't' =>
      array (
        0 => 'application/x-amf',
      ),
    ),
    'ami' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.amiga.ami',
      ),
    ),
    'amr' =>
    array (
      't' =>
      array (
        0 => 'audio/amr',
      ),
    ),
    'amz' =>
    array (
      't' =>
      array (
        0 => 'audio/x-amzxml',
      ),
    ),
    'ani' =>
    array (
      't' =>
      array (
        0 => 'application/x-navi-animation',
      ),
    ),
    'anim1' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim2' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim3' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim4' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim5' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim6' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim7' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim8' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anim9' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'animj' =>
    array (
      't' =>
      array (
        0 => 'video/x-anim',
      ),
    ),
    'anx' =>
    array (
      't' =>
      array (
        0 => 'application/annodex',
      ),
    ),
    'ape' =>
    array (
      't' =>
      array (
        0 => 'audio/x-ape',
      ),
    ),
    'apk' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.android.package-archive',
        1 => 'application/x-alpine-package-keeper-package',
      ),
    ),
    'apng' =>
    array (
      't' =>
      array (
        0 => 'image/apng',
      ),
    ),
    'appcache' =>
    array (
      't' =>
      array (
        0 => 'text/cache-manifest',
      ),
    ),
    'appdata.xml' =>
    array (
      't' =>
      array (
        0 => 'application/x-freedesktop-appstream-component',
      ),
    ),
    'appimage' =>
    array (
      't' =>
      array (
        0 => 'application/x-iso9660-appimage',
        1 => 'application/vnd.appimage',
      ),
    ),
    'appinstaller' =>
    array (
      't' =>
      array (
        0 => 'application/appinstaller',
      ),
    ),
    'application' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-application',
      ),
    ),
    'appx' =>
    array (
      't' =>
      array (
        0 => 'application/appx',
      ),
    ),
    'appxbundle' =>
    array (
      't' =>
      array (
        0 => 'application/appxbundle',
      ),
    ),
    'apr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-approach',
      ),
    ),
    'ar' =>
    array (
      't' =>
      array (
        0 => 'application/x-archive',
      ),
    ),
    'ar.sf3' =>
    array (
      't' =>
      array (
        0 => 'application/x.sf3-archive',
      ),
    ),
    'arc' =>
    array (
      't' =>
      array (
        0 => 'application/x-freearc',
      ),
    ),
    'arj' =>
    array (
      't' =>
      array (
        0 => 'application/x-arj',
      ),
    ),
    'arrow' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apache.arrow.file',
      ),
    ),
    'arrows' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apache.arrow.stream',
      ),
    ),
    'arw' =>
    array (
      't' =>
      array (
        0 => 'image/x-sony-arw',
      ),
    ),
    'as' =>
    array (
      't' =>
      array (
        0 => 'application/x-applix-spreadsheet',
      ),
    ),
    'asar' =>
    array (
      't' =>
      array (
        0 => 'application/x-asar',
      ),
    ),
    'asc' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-signature',
        1 => 'application/pgp-encrypted',
        2 => 'application/pgp-keys',
        3 => 'text/plain',
      ),
    ),
    'asd' =>
    array (
      't' =>
      array (
        0 => 'text/x-common-lisp',
      ),
    ),
    'ase' =>
    array (
      't' =>
      array (
        0 => 'image/x-aseprite',
      ),
    ),
    'aseprite' =>
    array (
      't' =>
      array (
        0 => 'image/x-aseprite',
      ),
    ),
    'asf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-asf',
      ),
    ),
    'asm' =>
    array (
      't' =>
      array (
        0 => 'text/x-asm',
      ),
    ),
    'aso' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.accpac.simply.aso',
      ),
    ),
    'asp' =>
    array (
      't' =>
      array (
        0 => 'application/x-asp',
      ),
    ),
    'ass' =>
    array (
      't' =>
      array (
        0 => 'text/x-ssa',
        1 => 'audio/aac',
      ),
    ),
    'astc' =>
    array (
      't' =>
      array (
        0 => 'image/astc',
      ),
    ),
    'asx' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-asx',
      ),
    ),
    'atc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.acucorp',
      ),
    ),
    'atom' =>
    array (
      't' =>
      array (
        0 => 'application/atom+xml',
      ),
    ),
    'atomcat' =>
    array (
      't' =>
      array (
        0 => 'application/atomcat+xml',
      ),
    ),
    'atomsvc' =>
    array (
      't' =>
      array (
        0 => 'application/atomsvc+xml',
      ),
    ),
    'atx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.antix.game-component',
      ),
    ),
    'au' =>
    array (
      't' =>
      array (
        0 => 'audio/basic',
      ),
    ),
    'au.sf3' =>
    array (
      't' =>
      array (
        0 => 'audio/x.sf3',
      ),
    ),
    'automount' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'avci' =>
    array (
      't' =>
      array (
        0 => 'image/avci',
      ),
    ),
    'avf' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'avi' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'avif' =>
    array (
      't' =>
      array (
        0 => 'image/avif',
      ),
    ),
    'avifs' =>
    array (
      't' =>
      array (
        0 => 'image/avif',
      ),
    ),
    'aw' =>
    array (
      't' =>
      array (
        0 => 'application/applixware',
        1 => 'application/x-applix-word',
      ),
    ),
    'awb' =>
    array (
      't' =>
      array (
        0 => 'audio/amr-wb',
      ),
    ),
    'awk' =>
    array (
      't' =>
      array (
        0 => 'text/x-awk',
        1 => 'text/x-gawk',
        2 => 'text/x-nawk',
      ),
    ),
    'axa' =>
    array (
      't' =>
      array (
        0 => 'audio/annodex',
      ),
    ),
    'axv' =>
    array (
      't' =>
      array (
        0 => 'video/annodex',
      ),
    ),
    'azf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.airzip.filesecure.azf',
      ),
    ),
    'azs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.airzip.filesecure.azs',
      ),
    ),
    'azw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.amazon.ebook',
      ),
    ),
    'azw3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.amazon.mobi8-ebook',
      ),
    ),
    'bak' =>
    array (
      't' =>
      array (
        0 => 'application/x-trash',
      ),
    ),
    'bas' =>
    array (
      't' =>
      array (
        0 => 'text/x-basic',
      ),
    ),
    'bat' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
        1 => 'application/x-bat',
      ),
    ),
    'bbappend' =>
    array (
      't' =>
      array (
        0 => 'text/x-bitbake',
      ),
    ),
    'bbclass' =>
    array (
      't' =>
      array (
        0 => 'text/x-bitbake',
      ),
    ),
    'bcpio' =>
    array (
      't' =>
      array (
        0 => 'application/x-bcpio',
      ),
    ),
    'bdf' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-bdf',
      ),
    ),
    'bdl' =>
    array (
      't' =>
      array (
        0 => 'application/x-git-bundle',
      ),
    ),
    'bdm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.syncml.dm+wbxml',
        1 => 'video/mp2t',
      ),
    ),
    'bdmv' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
      ),
    ),
    'bed' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.realvnc.bed',
      ),
    ),
    'bene' =>
    array (
      't' =>
      array (
        0 => 'font/x-fontobene',
      ),
    ),
    'bh2' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujitsu.oasysprs',
      ),
    ),
    'bib' =>
    array (
      't' =>
      array (
        0 => 'text/x-bibtex',
      ),
    ),
    'bik' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.radgamettools.bink',
      ),
    ),
    'bin' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'bk2' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.radgamettools.bink',
      ),
    ),
    'blb' =>
    array (
      't' =>
      array (
        0 => 'application/x-blorb',
      ),
    ),
    'blend' =>
    array (
      't' =>
      array (
        0 => 'application/x-blender',
      ),
    ),
    'blender' =>
    array (
      't' =>
      array (
        0 => 'application/x-blender',
      ),
    ),
    'blorb' =>
    array (
      't' =>
      array (
        0 => 'application/x-blorb',
      ),
    ),
    'blp' =>
    array (
      't' =>
      array (
        0 => 'text/x-blueprint',
      ),
    ),
    'bmi' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.bmi',
      ),
    ),
    'bmp' =>
    array (
      't' =>
      array (
        0 => 'image/bmp',
      ),
    ),
    'book' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.framemaker',
      ),
    ),
    'box' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.previewsystems.box',
      ),
    ),
    'boz' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2',
      ),
    ),
    'bpk' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'bps' =>
    array (
      't' =>
      array (
        0 => 'application/x-bps-patch',
      ),
    ),
    'br' =>
    array (
      't' =>
      array (
        0 => 'application/x-brotli',
      ),
    ),
    'brep' =>
    array (
      't' =>
      array (
        0 => 'model/x-brep',
      ),
    ),
    'brk' =>
    array (
      't' =>
      array (
        0 => 'chemical/x-pdb',
      ),
    ),
    'bsdiff' =>
    array (
      't' =>
      array (
        0 => 'application/x-bsdiff',
      ),
    ),
    'bst' =>
    array (
      't' =>
      array (
        0 => 'application/buildstream+yaml',
      ),
    ),
    'btif' =>
    array (
      't' =>
      array (
        0 => 'image/prs.btif',
      ),
    ),
    'bundle' =>
    array (
      't' =>
      array (
        0 => 'application/x-git-bundle',
      ),
    ),
    'bz' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip1',
      ),
    ),
    'bz2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2',
      ),
    ),
    'bz3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.bzip3',
      ),
    ),
    'c' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
        1 => 'text/x-csrc',
      ),
    ),
    'c++' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'c++m' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'c11amc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cluetrust.cartomobile-config',
      ),
    ),
    'c11amz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cluetrust.cartomobile-config-pkg',
      ),
    ),
    'c4d' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.clonk.c4group',
      ),
    ),
    'c4f' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.clonk.c4group',
      ),
    ),
    'c4g' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.clonk.c4group',
      ),
    ),
    'c4p' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.clonk.c4group',
      ),
    ),
    'c4u' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.clonk.c4group',
      ),
    ),
    'cab' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-cab-compressed',
      ),
    ),
    'caf' =>
    array (
      't' =>
      array (
        0 => 'audio/x-caf',
      ),
    ),
    'cap' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.tcpdump.pcap',
      ),
    ),
    'car' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.curl.car',
        1 => 'application/vnd.ipld.car',
      ),
    ),
    'cat' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-pki.seccat',
      ),
    ),
    'cb7' =>
    array (
      't' =>
      array (
        0 => 'application/x-cb7',
      ),
    ),
    'cba' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.comicbook-rar',
      ),
    ),
    'cbl' =>
    array (
      't' =>
      array (
        0 => 'text/x-cobol',
      ),
    ),
    'cbor' =>
    array (
      't' =>
      array (
        0 => 'application/cbor',
      ),
    ),
    'cbr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.comicbook-rar',
      ),
    ),
    'cbt' =>
    array (
      't' =>
      array (
        0 => 'application/x-cbt',
      ),
    ),
    'cbz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.comicbook+zip',
      ),
    ),
    'cc' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'cci' =>
    array (
      't' =>
      array (
        0 => 'application/x-nintendo-3ds-rom',
      ),
    ),
    'ccm' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'ccmx' =>
    array (
      't' =>
      array (
        0 => 'application/x-ccmx',
      ),
    ),
    'cct' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'ccxml' =>
    array (
      't' =>
      array (
        0 => 'application/ccxml+xml',
      ),
    ),
    'cda' =>
    array (
      't' =>
      array (
        0 => 'application/x-cdf',
      ),
    ),
    'cdbcmsg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.contact.cmsg',
      ),
    ),
    'cdf' =>
    array (
      't' =>
      array (
        0 => 'application/x-netcdf',
      ),
    ),
    'cdi' =>
    array (
      't' =>
      array (
        0 => 'application/x-discjuggler-cd-image',
      ),
    ),
    'cdkey' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mediastation.cdkey',
      ),
    ),
    'cdmia' =>
    array (
      't' =>
      array (
        0 => 'application/cdmi-capability',
      ),
    ),
    'cdmic' =>
    array (
      't' =>
      array (
        0 => 'application/cdmi-container',
      ),
    ),
    'cdmid' =>
    array (
      't' =>
      array (
        0 => 'application/cdmi-domain',
      ),
    ),
    'cdmio' =>
    array (
      't' =>
      array (
        0 => 'application/cdmi-object',
      ),
    ),
    'cdmiq' =>
    array (
      't' =>
      array (
        0 => 'application/cdmi-queue',
      ),
    ),
    'cdr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
        1 => 'application/x-vnd.corel.zcf.draw.document+zip',
      ),
    ),
    'cdx' =>
    array (
      't' =>
      array (
        0 => 'chemical/x-cdx',
      ),
    ),
    'cdx.json' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cyclonedx+json',
      ),
    ),
    'cdx.xml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cyclonedx+xml',
      ),
    ),
    'cdxml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.chemdraw+xml',
      ),
    ),
    'cdy' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cinderella',
      ),
    ),
    'cel' =>
    array (
      't' =>
      array (
        0 => 'image/x-kiss-cel',
      ),
    ),
    'cer' =>
    array (
      't' =>
      array (
        0 => 'application/pkix-cert',
        1 => 'application/x-x509-ca-cert',
      ),
    ),
    'cert' =>
    array (
      't' =>
      array (
        0 => 'application/pkix-cert',
        1 => 'application/x-x509-ca-cert',
      ),
    ),
    'cfs' =>
    array (
      't' =>
      array (
        0 => 'application/x-cfs-compressed',
      ),
    ),
    'cgb' =>
    array (
      't' =>
      array (
        0 => 'application/x-gameboy-color-rom',
      ),
    ),
    'cgm' =>
    array (
      't' =>
      array (
        0 => 'image/cgm',
      ),
    ),
    'ch8' =>
    array (
      't' =>
      array (
        0 => 'application/x-chip8-program',
      ),
    ),
    'chat' =>
    array (
      't' =>
      array (
        0 => 'application/x-chat',
      ),
    ),
    'chd' =>
    array (
      't' =>
      array (
        0 => 'application/x-mame-chd',
      ),
    ),
    'chm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-htmlhelp',
      ),
    ),
    'chrt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kchart',
        1 => 'application/x-kchart',
      ),
    ),
    'cif' =>
    array (
      't' =>
      array (
        0 => 'chemical/x-cif',
      ),
    ),
    'cii' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.anser-web-certificate-issue-initiation',
      ),
    ),
    'cil' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-artgalry',
      ),
    ),
    'cjs' =>
    array (
      't' =>
      array (
        0 => 'text/javascript',
      ),
    ),
    'cl' =>
    array (
      't' =>
      array (
        0 => 'text/x-opencl-csrc',
      ),
    ),
    'cla' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.claymore',
      ),
    ),
    'class' =>
    array (
      't' =>
      array (
        0 => 'application/x-java',
      ),
    ),
    'clcpp' =>
    array (
      't' =>
      array (
        0 => 'text/x-opencl-c++src',
      ),
    ),
    'clkk' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.crick.clicker.keyboard',
      ),
    ),
    'clkp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.crick.clicker.palette',
      ),
    ),
    'clkt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.crick.clicker.template',
      ),
    ),
    'clkw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.crick.clicker.wordbank',
      ),
    ),
    'clkx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.crick.clicker',
      ),
    ),
    'clp' =>
    array (
      't' =>
      array (
        0 => 'application/x-msclip',
      ),
    ),
    'clpi' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
      ),
    ),
    'cls' =>
    array (
      't' =>
      array (
        0 => 'text/x-tex',
      ),
    ),
    'cmake' =>
    array (
      't' =>
      array (
        0 => 'text/x-cmake',
      ),
    ),
    'cmake.in' =>
    array (
      't' =>
      array (
        0 => 'text/x-cmake',
      ),
    ),
    'cmc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cosmocaller',
      ),
    ),
    'cmd' =>
    array (
      't' =>
      array (
        0 => 'application/x-bat',
      ),
    ),
    'cmdf' =>
    array (
      't' =>
      array (
        0 => 'chemical/x-cmdf',
      ),
    ),
    'cml' =>
    array (
      't' =>
      array (
        0 => 'chemical/x-cml',
      ),
    ),
    'cmml' =>
    array (
      't' =>
      array (
        0 => 'text/cmml',
      ),
    ),
    'cmp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yellowriver-custom-menu',
      ),
    ),
    'cmx' =>
    array (
      't' =>
      array (
        0 => 'image/x-cmx',
      ),
    ),
    'cob' =>
    array (
      't' =>
      array (
        0 => 'text/x-cobol',
      ),
    ),
    'cod' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rim.cod',
      ),
    ),
    'coffee' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.coffeescript',
      ),
    ),
    'com' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
      ),
    ),
    'conf' =>
    array (
      't' =>
      array (
        0 => 'text/plain',
      ),
    ),
    'config.mts' =>
    array (
      't' =>
      array (
        0 => 'application/typescript',
      ),
    ),
    'config.ts' =>
    array (
      't' =>
      array (
        0 => 'application/typescript',
      ),
    ),
    'cpi' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
      ),
    ),
    'cpio' =>
    array (
      't' =>
      array (
        0 => 'application/x-cpio',
        1 => 'application/x-bcpio',
        2 => 'application/x-sv4cpio',
        3 => 'application/x-sv4crc',
      ),
    ),
    'cpio.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-cpio-compressed',
      ),
    ),
    'cpl' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
        1 => 'application/x-ms-ne-executable',
        2 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'cpp' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'cppm' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'cpt' =>
    array (
      't' =>
      array (
        0 => 'application/mac-compactpro',
      ),
    ),
    'cr' =>
    array (
      't' =>
      array (
        0 => 'text/x-crystal',
      ),
    ),
    'cr2' =>
    array (
      't' =>
      array (
        0 => 'image/x-canon-cr2',
      ),
    ),
    'cr3' =>
    array (
      't' =>
      array (
        0 => 'image/x-canon-cr3',
      ),
    ),
    'crd' =>
    array (
      't' =>
      array (
        0 => 'application/x-mscardfile',
      ),
    ),
    'crdownload' =>
    array (
      't' =>
      array (
        0 => 'application/x-partial-download',
      ),
    ),
    'crl' =>
    array (
      't' =>
      array (
        0 => 'application/pkix-crl',
      ),
    ),
    'crt' =>
    array (
      't' =>
      array (
        0 => 'application/x-x509-ca-cert',
        1 => 'application/pkix-cert',
        2 => 'application/x-commodore-crt',
      ),
    ),
    'crw' =>
    array (
      't' =>
      array (
        0 => 'image/x-canon-crw',
      ),
    ),
    'cryptonote' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rig.cryptonote',
      ),
    ),
    'cs' =>
    array (
      't' =>
      array (
        0 => 'text/x-csharp',
      ),
    ),
    'csh' =>
    array (
      't' =>
      array (
        0 => 'application/x-csh',
        1 => 'text/x-csh',
      ),
    ),
    'csml' =>
    array (
      't' =>
      array (
        0 => 'chemical/x-csml',
      ),
    ),
    'cso' =>
    array (
      't' =>
      array (
        0 => 'application/x-compressed-iso',
      ),
    ),
    'csp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.commonspace',
      ),
    ),
    'csr' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs10',
      ),
    ),
    'css' =>
    array (
      't' =>
      array (
        0 => 'text/css',
      ),
    ),
    'cst' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'csv' =>
    array (
      't' =>
      array (
        0 => 'text/csv',
      ),
    ),
    'csvs' =>
    array (
      't' =>
      array (
        0 => 'text/csv-schema',
      ),
    ),
    'cts' =>
    array (
      't' =>
      array (
        0 => 'application/typescript',
      ),
    ),
    'cu' =>
    array (
      't' =>
      array (
        0 => 'application/cu-seeme',
      ),
    ),
    'cue' =>
    array (
      't' =>
      array (
        0 => 'application/x-cue',
      ),
    ),
    'cur' =>
    array (
      't' =>
      array (
        0 => 'image/x-win-bitmap',
      ),
    ),
    'curl' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.curl',
      ),
    ),
    'cwk' =>
    array (
      't' =>
      array (
        0 => 'application/x-appleworks-document',
      ),
    ),
    'cww' =>
    array (
      't' =>
      array (
        0 => 'application/prs.cww',
      ),
    ),
    'cxt' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'cxx' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'cxxm' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'd' =>
    array (
      't' =>
      array (
        0 => 'text/x-dsrc',
      ),
    ),
    'd40' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-d80',
      ),
    ),
    'd64' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-d64-disk',
      ),
    ),
    'd71' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-d71-disk',
      ),
    ),
    'd80' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-d80-disk',
        1 => 'application/x-spectrum-d80',
      ),
    ),
    'd81' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-d81-disk',
      ),
    ),
    'd82' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-d82-disk',
      ),
    ),
    'd90' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-d90-disk',
      ),
    ),
    'dae' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.collada+xml',
      ),
    ),
    'daf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mobius.daf',
      ),
    ),
    'dar' =>
    array (
      't' =>
      array (
        0 => 'application/x-dar',
      ),
    ),
    'dart' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dart',
      ),
    ),
    'dataless' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fdsn.seed',
      ),
    ),
    'davmount' =>
    array (
      't' =>
      array (
        0 => 'application/davmount+xml',
      ),
    ),
    'dbf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dbf',
      ),
    ),
    'dbk' =>
    array (
      't' =>
      array (
        0 => 'application/docbook+xml',
      ),
    ),
    'dcl' =>
    array (
      't' =>
      array (
        0 => 'text/x-dcl',
      ),
    ),
    'dcm' =>
    array (
      't' =>
      array (
        0 => 'application/dicom',
      ),
    ),
    'dcr' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
        1 => 'image/x-kodak-dcr',
      ),
    ),
    'dcurl' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.curl.dcurl',
      ),
    ),
    'dd2' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oma.dd2+xml',
      ),
    ),
    'ddd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujixerox.ddd',
      ),
    ),
    'dds' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.ms-dds',
      ),
    ),
    'deb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.debian.binary-package',
      ),
    ),
    'def' =>
    array (
      't' =>
      array (
        0 => 'text/plain',
      ),
    ),
    'deploy' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'der' =>
    array (
      't' =>
      array (
        0 => 'application/x-x509-ca-cert',
        1 => 'application/pkcs7-mime',
        2 => 'application/pkcs7-signature',
        3 => 'application/pkcs8',
        4 => 'application/pkcs8-encrypted',
        5 => 'application/pkcs10',
        6 => 'application/pkix-cert',
        7 => 'application/pkix-crl',
        8 => 'application/x-pkcs7-certificates',
        9 => 'application/pkcs12',
      ),
    ),
    'desktop' =>
    array (
      't' =>
      array (
        0 => 'application/x-desktop',
      ),
    ),
    'device' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'dfac' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dreamfactory',
      ),
    ),
    'dff' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dff',
      ),
    ),
    'dgc' =>
    array (
      't' =>
      array (
        0 => 'application/x-dgc-compressed',
      ),
    ),
    'di' =>
    array (
      't' =>
      array (
        0 => 'text/x-dsrc',
      ),
    ),
    'dia' =>
    array (
      't' =>
      array (
        0 => 'application/x-dia-diagram',
      ),
    ),
    'dib' =>
    array (
      't' =>
      array (
        0 => 'image/bmp',
      ),
    ),
    'dic' =>
    array (
      't' =>
      array (
        0 => 'text/x-csrc',
      ),
    ),
    'diff' =>
    array (
      't' =>
      array (
        0 => 'text/x-patch',
      ),
    ),
    'dir' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'dis' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mobius.dis',
      ),
    ),
    'dist' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'distz' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'divx' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'djv' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.djvu',
        1 => 'image/vnd.djvu+multipage',
      ),
    ),
    'djvu' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.djvu',
        1 => 'image/vnd.djvu+multipage',
      ),
    ),
    'dll' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
        1 => 'application/x-lx-executable',
        2 => 'application/x-ms-ne-executable',
        3 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'dmg' =>
    array (
      't' =>
      array (
        0 => 'application/x-apple-diskimage',
      ),
    ),
    'dmp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.tcpdump.pcap',
      ),
    ),
    'dms' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'dna' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dna',
      ),
    ),
    'dng' =>
    array (
      't' =>
      array (
        0 => 'image/x-adobe-dng',
      ),
    ),
    'doc' =>
    array (
      't' =>
      array (
        0 => 'application/msword',
      ),
    ),
    'docbook' =>
    array (
      't' =>
      array (
        0 => 'application/docbook+xml',
      ),
    ),
    'dockerfile' =>
    array (
      't' =>
      array (
        0 => 'text/x-dockerfile',
      ),
    ),
    'dockerignore' =>
    array (
      't' =>
      array (
        0 => 'text/x-dockerignore',
      ),
    ),
    'docm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-word.document.macroenabled.12',
      ),
    ),
    'docx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
      ),
    ),
    'dot' =>
    array (
      't' =>
      array (
        0 => 'application/msword',
        1 => 'application/msword-template',
        2 => 'text/vnd.graphviz',
      ),
    ),
    'dotm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-word.template.macroenabled.12',
      ),
    ),
    'dotx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
      ),
    ),
    'dp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.osgi.dp',
      ),
    ),
    'dpg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dpgraph',
      ),
    ),
    'dpx' =>
    array (
      't' =>
      array (
        0 => 'image/dpx',
      ),
    ),
    'dra' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.dra',
      ),
    ),
    'drawio' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.jgraph.mxfile',
      ),
    ),
    'drawo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.drawoble.drawing+zip',
      ),
    ),
    'drl' =>
    array (
      't' =>
      array (
        0 => 'application/x-excellon',
      ),
    ),
    'drv' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
        1 => 'application/x-ms-ne-executable',
        2 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'dsc' =>
    array (
      't' =>
      array (
        0 => 'text/prs.lines.tag',
      ),
    ),
    'dsf' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dsf',
      ),
    ),
    'dsk' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-dsk',
      ),
    ),
    'dsl' =>
    array (
      't' =>
      array (
        0 => 'text/x-dsl',
      ),
    ),
    'dsm' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dsp',
      ),
    ),
    'dsp' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dsp',
        1 => 'text/x-ms-visualstudio.project',
      ),
    ),
    'dssc' =>
    array (
      't' =>
      array (
        0 => 'application/dssc+der',
      ),
    ),
    'dsw' =>
    array (
      't' =>
      array (
        0 => 'text/x-ms-visualstudio.workspace',
      ),
    ),
    'dtb' =>
    array (
      't' =>
      array (
        0 => 'application/x-dtbook+xml',
        1 => 'text/x-devicetree-binary',
      ),
    ),
    'dtd' =>
    array (
      't' =>
      array (
        0 => 'application/xml-dtd',
      ),
    ),
    'dts' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.dts',
        1 => 'text/x-devicetree-source',
      ),
    ),
    'dtshd' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.dts.hd',
      ),
    ),
    'dtsi' =>
    array (
      't' =>
      array (
        0 => 'text/x-devicetree-source',
      ),
    ),
    'dtx' =>
    array (
      't' =>
      array (
        0 => 'text/x-tex',
      ),
    ),
    'dump' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'dv' =>
    array (
      't' =>
      array (
        0 => 'video/dv',
      ),
    ),
    'dvb' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dvb.file',
      ),
    ),
    'dvi' =>
    array (
      't' =>
      array (
        0 => 'application/x-dvi',
      ),
    ),
    'dvi.bz2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzdvi',
      ),
    ),
    'dvi.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-gzdvi',
      ),
    ),
    'dwf' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.dwf',
      ),
    ),
    'dwg' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.dwg',
      ),
    ),
    'dxf' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.dxf',
      ),
    ),
    'dxp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.spotfire.dxp',
      ),
    ),
    'dxr' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'dylib' =>
    array (
      't' =>
      array (
        0 => 'application/x-mach-binary',
      ),
    ),
    'e' =>
    array (
      't' =>
      array (
        0 => 'text/x-eiffel',
      ),
    ),
    'e57' =>
    array (
      't' =>
      array (
        0 => 'model/e57',
      ),
    ),
    'ecelp4800' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.nuera.ecelp4800',
      ),
    ),
    'ecelp7470' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.nuera.ecelp7470',
      ),
    ),
    'ecelp9600' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.nuera.ecelp9600',
      ),
    ),
    'ecma' =>
    array (
      't' =>
      array (
        0 => 'application/ecmascript',
      ),
    ),
    'edl' =>
    array (
      't' =>
      array (
        0 => 'application/x-cmx3600-edl',
        1 => 'application/x-mpv-edl',
      ),
    ),
    'edm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.novadigm.edm',
      ),
    ),
    'edx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.novadigm.edx',
      ),
    ),
    'efi' =>
    array (
      't' =>
      array (
        0 => 'application/efi',
        1 => 'application/x-efi-linux-kernel',
      ),
    ),
    'efif' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.picsel',
      ),
    ),
    'egon' =>
    array (
      't' =>
      array (
        0 => 'application/x-egon',
      ),
    ),
    'ei6' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.pg.osasli',
      ),
    ),
    'eif' =>
    array (
      't' =>
      array (
        0 => 'text/x-eiffel',
      ),
    ),
    'el' =>
    array (
      't' =>
      array (
        0 => 'text/x-emacs-lisp',
      ),
    ),
    'elc' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'emf' =>
    array (
      't' =>
      array (
        0 => 'image/emf',
      ),
    ),
    'eml' =>
    array (
      't' =>
      array (
        0 => 'message/rfc822',
      ),
    ),
    'emma' =>
    array (
      't' =>
      array (
        0 => 'application/emma+xml',
      ),
    ),
    'emp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.emusic-emusic_package',
      ),
    ),
    'emz' =>
    array (
      't' =>
      array (
        0 => 'image/wmf',
      ),
    ),
    'ent' =>
    array (
      't' =>
      array (
        0 => 'application/xml-external-parsed-entity',
      ),
    ),
    'eol' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.digital-winds',
      ),
    ),
    'eot' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-fontobject',
      ),
    ),
    'eps' =>
    array (
      't' =>
      array (
        0 => 'application/postscript',
        1 => 'image/x-eps',
      ),
    ),
    'eps.bz2' =>
    array (
      't' =>
      array (
        0 => 'image/x-bzeps',
      ),
    ),
    'eps.gz' =>
    array (
      't' =>
      array (
        0 => 'image/x-gzeps',
      ),
    ),
    'epsf' =>
    array (
      't' =>
      array (
        0 => 'image/x-eps',
      ),
    ),
    'epsf.bz2' =>
    array (
      't' =>
      array (
        0 => 'image/x-bzeps',
      ),
    ),
    'epsf.gz' =>
    array (
      't' =>
      array (
        0 => 'image/x-gzeps',
      ),
    ),
    'epsi' =>
    array (
      't' =>
      array (
        0 => 'image/x-eps',
      ),
    ),
    'epsi.bz2' =>
    array (
      't' =>
      array (
        0 => 'image/x-bzeps',
      ),
    ),
    'epsi.gz' =>
    array (
      't' =>
      array (
        0 => 'image/x-gzeps',
      ),
    ),
    'epub' =>
    array (
      't' =>
      array (
        0 => 'application/epub+zip',
      ),
    ),
    'erf' =>
    array (
      't' =>
      array (
        0 => 'image/x-epson-erf',
      ),
    ),
    'eris' =>
    array (
      't' =>
      array (
        0 => 'application/x-eris-link+cbor',
      ),
    ),
    'erl' =>
    array (
      't' =>
      array (
        0 => 'text/x-erlang',
      ),
    ),
    'es' =>
    array (
      't' =>
      array (
        0 => 'application/ecmascript',
      ),
    ),
    'es3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.eszigno3+xml',
      ),
    ),
    'esa' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.osgi.subsystem',
      ),
    ),
    'escn' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.godot.scene.text',
      ),
    ),
    'esf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.epson.esf',
      ),
    ),
    'et3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.eszigno3+xml',
      ),
    ),
    'etheme' =>
    array (
      't' =>
      array (
        0 => 'application/x-e-theme',
      ),
    ),
    'etx' =>
    array (
      't' =>
      array (
        0 => 'text/x-setext',
      ),
    ),
    'eva' =>
    array (
      't' =>
      array (
        0 => 'application/x-eva',
      ),
    ),
    'evy' =>
    array (
      't' =>
      array (
        0 => 'application/x-envoy',
      ),
    ),
    'ex' =>
    array (
      't' =>
      array (
        0 => 'text/x-elixir',
      ),
    ),
    'exe' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
        1 => 'application/x-dosexec',
        2 => 'application/x-lx-executable',
        3 => 'application/x-ms-ne-executable',
        4 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'exi' =>
    array (
      't' =>
      array (
        0 => 'application/exi',
      ),
    ),
    'exr' =>
    array (
      't' =>
      array (
        0 => 'image/x-exr',
      ),
    ),
    'exs' =>
    array (
      't' =>
      array (
        0 => 'text/x-elixir',
      ),
    ),
    'ext' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.novadigm.ext',
      ),
    ),
    'ez' =>
    array (
      't' =>
      array (
        0 => 'application/andrew-inset',
      ),
    ),
    'ez2' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ezpix-album',
      ),
    ),
    'ez3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ezpix-package',
      ),
    ),
    'f' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'f03' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'f08' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'f4a' =>
    array (
      't' =>
      array (
        0 => 'audio/mp4',
      ),
    ),
    'f4b' =>
    array (
      't' =>
      array (
        0 => 'audio/x-m4b',
      ),
    ),
    'f4v' =>
    array (
      't' =>
      array (
        0 => 'video/x-f4v',
        1 => 'video/mp4',
      ),
    ),
    'f77' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'f90' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'f95' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'fasl' =>
    array (
      't' =>
      array (
        0 => 'text/x-common-lisp',
      ),
    ),
    'fb2' =>
    array (
      't' =>
      array (
        0 => 'application/x-fictionbook+xml',
      ),
    ),
    'fb2.zip' =>
    array (
      't' =>
      array (
        0 => 'application/x-zip-compressed-fb2',
      ),
    ),
    'fbs' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.fastbidsheet',
      ),
    ),
    'fcdt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.formscentral.fcdt',
      ),
    ),
    'fcs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.isac.fcs',
      ),
    ),
    'fd' =>
    array (
      't' =>
      array (
        0 => 'application/x-raw-floppy-disk-image',
      ),
    ),
    'fdf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fdf',
      ),
    ),
    'fds' =>
    array (
      't' =>
      array (
        0 => 'application/x-fds-disk',
      ),
    ),
    'fe_launch' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.denovo.fcselayout-link',
      ),
    ),
    'feature' =>
    array (
      't' =>
      array (
        0 => 'text/x-gherkin',
      ),
    ),
    'ff' =>
    array (
      't' =>
      array (
        0 => 'image/x-farbfeld',
      ),
    ),
    'fff' =>
    array (
      't' =>
      array (
        0 => 'image/x-hasselblad-fff',
      ),
    ),
    'fg5' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujitsu.oasysgp',
      ),
    ),
    'fgb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fgb',
      ),
    ),
    'fgd' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'fh' =>
    array (
      't' =>
      array (
        0 => 'image/x-freehand',
      ),
    ),
    'fh4' =>
    array (
      't' =>
      array (
        0 => 'image/x-freehand',
      ),
    ),
    'fh5' =>
    array (
      't' =>
      array (
        0 => 'image/x-freehand',
      ),
    ),
    'fh7' =>
    array (
      't' =>
      array (
        0 => 'image/x-freehand',
      ),
    ),
    'fhc' =>
    array (
      't' =>
      array (
        0 => 'image/x-freehand',
      ),
    ),
    'fi' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'fidus' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fiduswriter+zip',
      ),
    ),
    'fidusbook' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fiduswriter.book+zip',
      ),
    ),
    'fidustemplate' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fiduswriter.template+zip',
      ),
    ),
    'fig' =>
    array (
      't' =>
      array (
        0 => 'application/x-xfig',
        1 => 'image/x-xfig',
      ),
    ),
    'fii' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'fish' =>
    array (
      't' =>
      array (
        0 => 'application/x-fishscript',
      ),
    ),
    'fit' =>
    array (
      't' =>
      array (
        0 => 'application/fits',
      ),
    ),
    'fits' =>
    array (
      't' =>
      array (
        0 => 'application/fits',
      ),
    ),
    'fl' =>
    array (
      't' =>
      array (
        0 => 'application/x-fluid',
      ),
    ),
    'flac' =>
    array (
      't' =>
      array (
        0 => 'audio/flac',
      ),
    ),
    'flatpak' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.flatpak',
      ),
    ),
    'flatpakref' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.flatpak.ref',
      ),
    ),
    'flatpakrepo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.flatpak.repo',
      ),
    ),
    'flc' =>
    array (
      't' =>
      array (
        0 => 'video/x-flic',
      ),
    ),
    'fli' =>
    array (
      't' =>
      array (
        0 => 'video/x-flic',
      ),
    ),
    'flo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.micrografx.flo',
      ),
    ),
    'flv' =>
    array (
      't' =>
      array (
        0 => 'video/x-flv',
      ),
    ),
    'flw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kivio',
        1 => 'application/x-kivio',
      ),
    ),
    'flx' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.fmi.flexstor',
      ),
    ),
    'fly' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.fly',
      ),
    ),
    'fm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.framemaker',
      ),
    ),
    'fnc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.frogans.fnc',
      ),
    ),
    'fo' =>
    array (
      't' =>
      array (
        0 => 'text/x-xslfo',
      ),
    ),
    'fodg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.graphics-flat-xml',
      ),
    ),
    'fodp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.presentation-flat-xml',
      ),
    ),
    'fods' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.spreadsheet-flat-xml',
      ),
    ),
    'fodt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.text-flat-xml',
      ),
    ),
    'for' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'fpp' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'fpx' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.fpx',
      ),
    ),
    'frame' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.framemaker',
      ),
    ),
    'fsc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fsc.weblaunch',
      ),
    ),
    'fst' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.fst',
        1 => 'audio/x-mod',
      ),
    ),
    'ftc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fluxtime.clip',
      ),
    ),
    'fti' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.anser-web-funds-transfer-initiation',
      ),
    ),
    'ftn' =>
    array (
      't' =>
      array (
        0 => 'text/x-fortran',
      ),
    ),
    'fts' =>
    array (
      't' =>
      array (
        0 => 'application/fits',
      ),
    ),
    'fvt' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.fvt',
      ),
    ),
    'fxbm' =>
    array (
      't' =>
      array (
        0 => 'image/x-flipper-fxbm',
      ),
    ),
    'fxm' =>
    array (
      't' =>
      array (
        0 => 'video/x-javafx',
      ),
    ),
    'fxml' =>
    array (
      't' =>
      array (
        0 => 'text/x-fxml+xml',
      ),
    ),
    'fxp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.fxp',
      ),
    ),
    'fxpl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.fxp',
      ),
    ),
    'fzs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fuzzysheet',
      ),
    ),
    'g2w' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geoplan',
      ),
    ),
    'g3' =>
    array (
      't' =>
      array (
        0 => 'image/g3fax',
      ),
    ),
    'g3w' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geospace',
      ),
    ),
    'g64' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-g64-disk',
      ),
    ),
    'g71' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-g71-disk',
      ),
    ),
    'gac' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.groove-account',
      ),
    ),
    'gam' =>
    array (
      't' =>
      array (
        0 => 'application/x-tads',
      ),
    ),
    'gb' =>
    array (
      't' =>
      array (
        0 => 'application/x-gameboy-rom',
      ),
    ),
    'gba' =>
    array (
      't' =>
      array (
        0 => 'application/x-gba-rom',
      ),
    ),
    'gbc' =>
    array (
      't' =>
      array (
        0 => 'application/x-gameboy-color-rom',
      ),
    ),
    'gbr' =>
    array (
      't' =>
      array (
        0 => 'application/rpki-ghostbusters',
        1 => 'image/x-gimp-gbr',
        2 => 'application/vnd.gerber',
      ),
    ),
    'gbrjob' =>
    array (
      't' =>
      array (
        0 => 'application/x-gerber-job',
      ),
    ),
    'gca' =>
    array (
      't' =>
      array (
        0 => 'application/x-gca-compressed',
      ),
    ),
    'gcode' =>
    array (
      't' =>
      array (
        0 => 'text/x.gcode',
      ),
    ),
    'gcrd' =>
    array (
      't' =>
      array (
        0 => 'text/vcard',
      ),
    ),
    'gd' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.godot.gdscript',
      ),
    ),
    'gdi' =>
    array (
      't' =>
      array (
        0 => 'application/x-gd-rom-cue',
      ),
    ),
    'gdl' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.gdl',
      ),
    ),
    'gdshader' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.godot.gdshader',
      ),
    ),
    'ged' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.familysearch.gedcom',
      ),
    ),
    'gedcom' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.familysearch.gedcom',
      ),
    ),
    'gem' =>
    array (
      't' =>
      array (
        0 => 'application/x-tar',
      ),
    ),
    'gen' =>
    array (
      't' =>
      array (
        0 => 'application/x-genesis-rom',
      ),
    ),
    'geo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dynageo',
      ),
    ),
    'geo.json' =>
    array (
      't' =>
      array (
        0 => 'application/geo+json',
      ),
    ),
    'geojson' =>
    array (
      't' =>
      array (
        0 => 'application/geo+json',
      ),
    ),
    'gex' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geometry-explorer',
      ),
    ),
    'gf' =>
    array (
      't' =>
      array (
        0 => 'application/x-tex-gf',
      ),
    ),
    'gff' =>
    array (
      't' =>
      array (
        0 => 'text/gff3',
      ),
    ),
    'gff3' =>
    array (
      't' =>
      array (
        0 => 'text/gff3',
      ),
    ),
    'gg' =>
    array (
      't' =>
      array (
        0 => 'application/x-gamegear-rom',
      ),
    ),
    'ggb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geogebra.file',
      ),
    ),
    'ggs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geogebra.slides',
      ),
    ),
    'ggt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geogebra.tool',
      ),
    ),
    'ghf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.groove-help',
      ),
    ),
    'gif' =>
    array (
      't' =>
      array (
        0 => 'image/gif',
      ),
    ),
    'gih' =>
    array (
      't' =>
      array (
        0 => 'image/x-gimp-gih',
      ),
    ),
    'gim' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.groove-identity-message',
      ),
    ),
    'gitbundle' =>
    array (
      't' =>
      array (
        0 => 'application/x-git-bundle',
      ),
    ),
    'glade' =>
    array (
      't' =>
      array (
        0 => 'application/x-glade',
      ),
    ),
    'glb' =>
    array (
      't' =>
      array (
        0 => 'model/gltf-binary',
      ),
    ),
    'gleam' =>
    array (
      't' =>
      array (
        0 => 'text/x-gleam',
      ),
    ),
    'gltf' =>
    array (
      't' =>
      array (
        0 => 'model/gltf+json',
      ),
    ),
    'gml' =>
    array (
      't' =>
      array (
        0 => 'application/gml+xml',
      ),
    ),
    'gmo' =>
    array (
      't' =>
      array (
        0 => 'application/x-gettext-translation',
      ),
    ),
    'gmx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.gmx',
      ),
    ),
    'gnc' =>
    array (
      't' =>
      array (
        0 => 'application/x-gnucash',
      ),
    ),
    'gnd' =>
    array (
      't' =>
      array (
        0 => 'application/gnunet-directory',
      ),
    ),
    'gnucash' =>
    array (
      't' =>
      array (
        0 => 'application/x-gnucash',
      ),
    ),
    'gnumeric' =>
    array (
      't' =>
      array (
        0 => 'application/x-gnumeric',
      ),
    ),
    'gnuplot' =>
    array (
      't' =>
      array (
        0 => 'application/x-gnuplot',
      ),
    ),
    'go' =>
    array (
      't' =>
      array (
        0 => 'text/x-go',
      ),
    ),
    'gp' =>
    array (
      't' =>
      array (
        0 => 'application/x-gnuplot',
      ),
    ),
    'gpg' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-encrypted',
        1 => 'application/pgp-keys',
        2 => 'application/pgp-signature',
      ),
    ),
    'gph' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.flographit',
      ),
    ),
    'gpkg' =>
    array (
      't' =>
      array (
        0 => 'application/geopackage+sqlite3',
      ),
    ),
    'gplt' =>
    array (
      't' =>
      array (
        0 => 'application/x-gnuplot',
      ),
    ),
    'gpx' =>
    array (
      't' =>
      array (
        0 => 'application/gpx+xml',
      ),
    ),
    'gqf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.grafeq',
      ),
    ),
    'gqs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.grafeq',
      ),
    ),
    'gra' =>
    array (
      't' =>
      array (
        0 => 'application/x-graphite',
      ),
    ),
    'gradle' =>
    array (
      't' =>
      array (
        0 => 'text/x-gradle',
      ),
    ),
    'gradle.kts' =>
    array (
      't' =>
      array (
        0 => 'text/x-gradle-kts',
      ),
    ),
    'gram' =>
    array (
      't' =>
      array (
        0 => 'application/srgs',
      ),
    ),
    'gramps' =>
    array (
      't' =>
      array (
        0 => 'application/x-gramps-xml',
      ),
    ),
    'gre' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geometry-explorer',
      ),
    ),
    'groovy' =>
    array (
      't' =>
      array (
        0 => 'text/x-groovy',
      ),
    ),
    'grv' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.groove-injector',
      ),
    ),
    'grxml' =>
    array (
      't' =>
      array (
        0 => 'application/srgs+xml',
      ),
    ),
    'gs' =>
    array (
      't' =>
      array (
        0 => 'text/x-genie',
      ),
    ),
    'gsf' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-ghostscript',
        1 => 'application/x-font-type1',
      ),
    ),
    'gsh' =>
    array (
      't' =>
      array (
        0 => 'text/x-groovy',
      ),
    ),
    'gsm' =>
    array (
      't' =>
      array (
        0 => 'audio/x-gsm',
      ),
    ),
    'gtar' =>
    array (
      't' =>
      array (
        0 => 'application/x-tar',
      ),
    ),
    'gtm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.groove-tool-message',
      ),
    ),
    'gtw' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.gtw',
      ),
    ),
    'gv' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.graphviz',
      ),
    ),
    'gvp' =>
    array (
      't' =>
      array (
        0 => 'text/x-google-video-pointer',
      ),
    ),
    'gvy' =>
    array (
      't' =>
      array (
        0 => 'text/x-groovy',
      ),
    ),
    'gx' =>
    array (
      't' =>
      array (
        0 => 'text/x-gcode-gx',
      ),
    ),
    'gxf' =>
    array (
      't' =>
      array (
        0 => 'application/gxf',
      ),
    ),
    'gxt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.geonext',
      ),
    ),
    'gy' =>
    array (
      't' =>
      array (
        0 => 'text/x-groovy',
      ),
    ),
    'gz' =>
    array (
      't' =>
      array (
        0 => 'application/gzip',
      ),
    ),
    'h' =>
    array (
      't' =>
      array (
        0 => 'text/x-chdr',
      ),
    ),
    'h++' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++hdr',
      ),
    ),
    'h261' =>
    array (
      't' =>
      array (
        0 => 'video/h261',
      ),
    ),
    'h263' =>
    array (
      't' =>
      array (
        0 => 'video/h263',
      ),
    ),
    'h264' =>
    array (
      't' =>
      array (
        0 => 'video/h264',
      ),
    ),
    'h4' =>
    array (
      't' =>
      array (
        0 => 'application/x-hdf',
      ),
    ),
    'h5' =>
    array (
      't' =>
      array (
        0 => 'application/x-hdf',
      ),
    ),
    'ha' =>
    array (
      't' =>
      array (
        0 => 'text/x-hare',
      ),
    ),
    'hal' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hal+xml',
      ),
    ),
    'har' =>
    array (
      't' =>
      array (
        0 => 'application/har+json',
      ),
    ),
    'hbci' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hbci',
      ),
    ),
    'hdf' =>
    array (
      't' =>
      array (
        0 => 'application/x-hdf',
        1 => 'application/x-spectrum-hdf',
      ),
    ),
    'hdf4' =>
    array (
      't' =>
      array (
        0 => 'application/x-hdf',
      ),
    ),
    'hdf5' =>
    array (
      't' =>
      array (
        0 => 'application/x-hdf',
      ),
    ),
    'hdp' =>
    array (
      't' =>
      array (
        0 => 'image/jxr',
      ),
    ),
    'hdr' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.radiance',
      ),
    ),
    'heic' =>
    array (
      't' =>
      array (
        0 => 'image/heic',
        1 => 'image/heif',
      ),
    ),
    'heics' =>
    array (
      't' =>
      array (
        0 => 'image/heic-sequence',
      ),
    ),
    'heif' =>
    array (
      't' =>
      array (
        0 => 'image/heif',
      ),
    ),
    'heifs' =>
    array (
      't' =>
      array (
        0 => 'image/heif-sequence',
      ),
    ),
    'hej2' =>
    array (
      't' =>
      array (
        0 => 'image/hej2k',
      ),
    ),
    'hfe' =>
    array (
      't' =>
      array (
        0 => 'application/x-hfe-floppy-image',
      ),
    ),
    'hh' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++hdr',
      ),
    ),
    'hif' =>
    array (
      't' =>
      array (
        0 => 'image/heif',
      ),
    ),
    'hlp' =>
    array (
      't' =>
      array (
        0 => 'application/winhlp',
      ),
    ),
    'hp' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++hdr',
      ),
    ),
    'hpgl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hp-hpgl',
      ),
    ),
    'hpid' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hp-hpid',
      ),
    ),
    'hpp' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++hdr',
      ),
    ),
    'hps' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hp-hps',
      ),
    ),
    'hqx' =>
    array (
      't' =>
      array (
        0 => 'application/mac-binhex40',
      ),
    ),
    'hs' =>
    array (
      't' =>
      array (
        0 => 'text/x-haskell',
      ),
    ),
    'hta' =>
    array (
      't' =>
      array (
        0 => 'application/hta',
      ),
    ),
    'htc' =>
    array (
      't' =>
      array (
        0 => 'text/x-component',
      ),
    ),
    'htke' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kenameaapp',
      ),
    ),
    'htm' =>
    array (
      't' =>
      array (
        0 => 'text/html',
        1 => 'application/xhtml+xml',
      ),
    ),
    'html' =>
    array (
      't' =>
      array (
        0 => 'text/html',
        1 => 'application/xhtml+xml',
      ),
    ),
    'hvd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yamaha.hv-dic',
      ),
    ),
    'hvp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yamaha.hv-voice',
      ),
    ),
    'hvs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yamaha.hv-script',
      ),
    ),
    'hwp' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwp',
      ),
    ),
    'hwpx' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwpx',
      ),
    ),
    'hwt' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwt',
      ),
    ),
    'hxx' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++hdr',
      ),
    ),
    'i2g' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.intergeo',
      ),
    ),
    'ica' =>
    array (
      't' =>
      array (
        0 => 'application/x-ica',
      ),
    ),
    'icalendar' =>
    array (
      't' =>
      array (
        0 => 'text/calendar',
      ),
    ),
    'icb' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'icc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.iccprofile',
      ),
    ),
    'ice' =>
    array (
      't' =>
      array (
        0 => 'x-conference/x-cooltalk',
      ),
    ),
    'icm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.iccprofile',
      ),
    ),
    'icns' =>
    array (
      't' =>
      array (
        0 => 'image/x-icns',
      ),
    ),
    'ico' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.microsoft.icon',
      ),
    ),
    'ics' =>
    array (
      't' =>
      array (
        0 => 'text/calendar',
      ),
    ),
    'idl' =>
    array (
      't' =>
      array (
        0 => 'text/x-idl',
      ),
    ),
    'ief' =>
    array (
      't' =>
      array (
        0 => 'image/ief',
      ),
    ),
    'ifb' =>
    array (
      't' =>
      array (
        0 => 'text/calendar',
      ),
    ),
    'iff' =>
    array (
      't' =>
      array (
        0 => 'image/x-ilbm',
      ),
    ),
    'ifm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shana.informed.formdata',
      ),
    ),
    'iges' =>
    array (
      't' =>
      array (
        0 => 'model/iges',
      ),
    ),
    'igl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.igloader',
      ),
    ),
    'igm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.insors.igm',
      ),
    ),
    'igs' =>
    array (
      't' =>
      array (
        0 => 'model/iges',
      ),
    ),
    'igx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.micrografx.igx',
      ),
    ),
    'iif' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shana.informed.interchange',
      ),
    ),
    'iiq' =>
    array (
      't' =>
      array (
        0 => 'image/x-phaseone-iiq',
      ),
    ),
    'ilbm' =>
    array (
      't' =>
      array (
        0 => 'image/x-ilbm',
      ),
    ),
    'ime' =>
    array (
      't' =>
      array (
        0 => 'text/x-imelody',
      ),
    ),
    'img' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.img',
      ),
    ),
    'img.sf3' =>
    array (
      't' =>
      array (
        0 => 'image/x.sf3',
      ),
    ),
    'img.xz' =>
    array (
      't' =>
      array (
        0 => 'application/x-raw-disk-image-xz-compressed',
      ),
    ),
    'imp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.accpac.simply.imp',
      ),
    ),
    'ims' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-ims',
      ),
    ),
    'imy' =>
    array (
      't' =>
      array (
        0 => 'text/x-imelody',
      ),
    ),
    'in' =>
    array (
      't' =>
      array (
        0 => 'text/plain',
      ),
    ),
    'inary' =>
    array (
      't' =>
      array (
        0 => 'application/x-inary',
      ),
    ),
    'ink' =>
    array (
      't' =>
      array (
        0 => 'application/inkml+xml',
      ),
    ),
    'inkml' =>
    array (
      't' =>
      array (
        0 => 'application/inkml+xml',
      ),
    ),
    'ins' =>
    array (
      't' =>
      array (
        0 => 'text/x-tex',
      ),
    ),
    'install' =>
    array (
      't' =>
      array (
        0 => 'application/x-install-instructions',
      ),
    ),
    'iota' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.astraea-software.iota',
      ),
    ),
    'ipf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.softpres-ipf-disk-image',
      ),
    ),
    'ipfix' =>
    array (
      't' =>
      array (
        0 => 'application/ipfix',
      ),
    ),
    'ipk' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shana.informed.package',
      ),
    ),
    'ips' =>
    array (
      't' =>
      array (
        0 => 'application/x-ips-patch',
      ),
    ),
    'iptables' =>
    array (
      't' =>
      array (
        0 => 'text/x-iptables',
      ),
    ),
    'ipynb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.jupyter',
      ),
    ),
    'irm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ibm.rights-management',
      ),
    ),
    'irp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.irepository.package+xml',
      ),
    ),
    'iso' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.iso',
        1 => 'application/x-sega-cd-rom',
        2 => 'application/x-saturn-rom',
        3 => 'application/x-dreamcast-rom',
        4 => 'application/x-wii-rom',
        5 => 'application/x-gamecube-rom',
      ),
    ),
    'iso9660' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.iso',
      ),
    ),
    'it' =>
    array (
      't' =>
      array (
        0 => 'audio/x-it',
      ),
    ),
    'it87' =>
    array (
      't' =>
      array (
        0 => 'application/x-it87',
      ),
    ),
    'itp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shana.informed.formtemplate',
      ),
    ),
    'its' =>
    array (
      't' =>
      array (
        0 => 'application/its+xml',
      ),
    ),
    'ivp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.immervision-ivp',
      ),
    ),
    'ivu' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.immervision-ivu',
      ),
    ),
    'ixx' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'j2c' =>
    array (
      't' =>
      array (
        0 => 'image/j2c',
      ),
    ),
    'j2k' =>
    array (
      't' =>
      array (
        0 => 'image/j2c',
      ),
    ),
    'jad' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.sun.j2me.app-descriptor',
      ),
    ),
    'jam' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.jam',
      ),
    ),
    'jar' =>
    array (
      't' =>
      array (
        0 => 'application/java-archive',
      ),
    ),
    'java' =>
    array (
      't' =>
      array (
        0 => 'text/x-java-source',
        1 => 'text/x-java',
      ),
    ),
    'jceks' =>
    array (
      't' =>
      array (
        0 => 'application/x-java-jce-keystore',
      ),
    ),
    'jfif' =>
    array (
      't' =>
      array (
        0 => 'image/jpeg',
      ),
    ),
    'jhc' =>
    array (
      't' =>
      array (
        0 => 'image/jphc',
      ),
    ),
    'jisp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.jisp',
      ),
    ),
    'jks' =>
    array (
      't' =>
      array (
        0 => 'application/x-java-keystore',
      ),
    ),
    'jl' =>
    array (
      't' =>
      array (
        0 => 'text/julia',
      ),
    ),
    'jls' =>
    array (
      't' =>
      array (
        0 => 'image/jls',
      ),
    ),
    'jlt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hp-jlyt',
      ),
    ),
    'jng' =>
    array (
      't' =>
      array (
        0 => 'image/x-jng',
      ),
    ),
    'jnlp' =>
    array (
      't' =>
      array (
        0 => 'application/x-java-jnlp-file',
      ),
    ),
    'joda' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.joost.joda-archive',
      ),
    ),
    'jos' =>
    array (
      't' =>
      array (
        0 => 'application/x-josm-session+xml',
      ),
    ),
    'joz' =>
    array (
      't' =>
      array (
        0 => 'application/x-josm-session+zip',
      ),
    ),
    'jp2' =>
    array (
      't' =>
      array (
        0 => 'image/jp2',
      ),
    ),
    'jpc' =>
    array (
      't' =>
      array (
        0 => 'image/j2c',
      ),
    ),
    'jpe' =>
    array (
      't' =>
      array (
        0 => 'image/jpeg',
      ),
    ),
    'jpeg' =>
    array (
      't' =>
      array (
        0 => 'image/jpeg',
      ),
    ),
    'jpf' =>
    array (
      't' =>
      array (
        0 => 'image/jpx',
      ),
    ),
    'jpg' =>
    array (
      't' =>
      array (
        0 => 'image/jpeg',
      ),
    ),
    'jpg2' =>
    array (
      't' =>
      array (
        0 => 'image/jp2',
      ),
    ),
    'jpgm' =>
    array (
      't' =>
      array (
        0 => 'video/jpm',
        1 => 'image/jpm',
      ),
    ),
    'jpgv' =>
    array (
      't' =>
      array (
        0 => 'video/jpeg',
      ),
    ),
    'jph' =>
    array (
      't' =>
      array (
        0 => 'image/jph',
      ),
    ),
    'jpm' =>
    array (
      't' =>
      array (
        0 => 'video/jpm',
        1 => 'image/jpm',
      ),
    ),
    'jpr' =>
    array (
      't' =>
      array (
        0 => 'application/x-jbuilder-project',
      ),
    ),
    'jpx' =>
    array (
      't' =>
      array (
        0 => 'application/x-jbuilder-project',
        1 => 'image/jpx',
      ),
    ),
    'jrd' =>
    array (
      't' =>
      array (
        0 => 'application/jrd+json',
      ),
    ),
    'js' =>
    array (
      't' =>
      array (
        0 => 'text/javascript',
      ),
    ),
    'jse' =>
    array (
      't' =>
      array (
        0 => 'text/jscript.encode',
      ),
    ),
    'jsm' =>
    array (
      't' =>
      array (
        0 => 'text/javascript',
      ),
    ),
    'json' =>
    array (
      't' =>
      array (
        0 => 'application/json',
        1 => 'application/schema+json',
      ),
    ),
    'json-patch' =>
    array (
      't' =>
      array (
        0 => 'application/json-patch+json',
      ),
    ),
    'json5' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'jsonld' =>
    array (
      't' =>
      array (
        0 => 'application/ld+json',
      ),
    ),
    'jsonml' =>
    array (
      't' =>
      array (
        0 => 'application/jsonml+json',
      ),
    ),
    'jsx' =>
    array (
      't' =>
      array (
        0 => 'text/jsx',
      ),
    ),
    'jxl' =>
    array (
      't' =>
      array (
        0 => 'image/jxl',
      ),
    ),
    'jxr' =>
    array (
      't' =>
      array (
        0 => 'image/jxr',
      ),
    ),
    'jxs' =>
    array (
      't' =>
      array (
        0 => 'image/jxs',
        1 => 'image/jxsc',
      ),
    ),
    'jxsc' =>
    array (
      't' =>
      array (
        0 => 'image/jxsc',
      ),
    ),
    'jxsi' =>
    array (
      't' =>
      array (
        0 => 'image/jxsi',
      ),
    ),
    'jxss' =>
    array (
      't' =>
      array (
        0 => 'image/jxss',
      ),
    ),
    'k25' =>
    array (
      't' =>
      array (
        0 => 'image/x-kodak-k25',
      ),
    ),
    'k7' =>
    array (
      't' =>
      array (
        0 => 'application/x-thomson-cassette',
      ),
    ),
    'kar' =>
    array (
      't' =>
      array (
        0 => 'audio/midi',
      ),
    ),
    'karbon' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.karbon',
        1 => 'application/x-karbon',
      ),
    ),
    'kcf' =>
    array (
      't' =>
      array (
        0 => 'image/x-kiss-cel',
      ),
    ),
    'kdb' =>
    array (
      't' =>
      array (
        0 => 'application/x-keepass',
      ),
    ),
    'kdbx' =>
    array (
      't' =>
      array (
        0 => 'application/x-keepass2',
      ),
    ),
    'kdc' =>
    array (
      't' =>
      array (
        0 => 'image/x-kodak-kdc',
      ),
    ),
    'kdelnk' =>
    array (
      't' =>
      array (
        0 => 'application/x-desktop',
      ),
    ),
    'kdf' =>
    array (
      't' =>
      array (
        0 => 'application/x-kugar',
      ),
    ),
    'kexi' =>
    array (
      't' =>
      array (
        0 => 'application/x-kexiproject-sqlite2',
        1 => 'application/x-kexiproject-sqlite3',
      ),
    ),
    'kexic' =>
    array (
      't' =>
      array (
        0 => 'application/x-kexi-connectiondata',
      ),
    ),
    'kexis' =>
    array (
      't' =>
      array (
        0 => 'application/x-kexiproject-shortcut',
      ),
    ),
    'key' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-keys',
        1 => 'application/pkcs8',
        2 => 'application/x-gnupg-private-key',
        3 => 'application/vnd.apple.keynote',
      ),
    ),
    'kfo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kformula',
        1 => 'application/x-kformula',
      ),
    ),
    'kfx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.amazon.mobi8-ebook',
      ),
    ),
    'kia' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kidspiration',
      ),
    ),
    'kil' =>
    array (
      't' =>
      array (
        0 => 'application/x-killustrator',
      ),
    ),
    'kino' =>
    array (
      't' =>
      array (
        0 => 'application/smil+xml',
      ),
    ),
    'kml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.google-earth.kml+xml',
      ),
    ),
    'kmz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.google-earth.kmz',
      ),
    ),
    'kne' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kinar',
      ),
    ),
    'knp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kinar',
      ),
    ),
    'kon' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kontour',
        1 => 'application/x-kontour',
      ),
    ),
    'kpm' =>
    array (
      't' =>
      array (
        0 => 'application/x-kpovmodeler',
      ),
    ),
    'kpr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kpresenter',
        1 => 'application/x-kpresenter',
      ),
    ),
    'kpt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kpresenter',
        1 => 'application/x-kpresenter',
      ),
    ),
    'kpxx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ds-keypoint',
      ),
    ),
    'kra' =>
    array (
      't' =>
      array (
        0 => 'application/x-krita',
      ),
    ),
    'krz' =>
    array (
      't' =>
      array (
        0 => 'application/x-krita',
      ),
    ),
    'ks' =>
    array (
      't' =>
      array (
        0 => 'application/x-java-keystore',
      ),
    ),
    'ksp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kspread',
        1 => 'application/x-kspread',
      ),
    ),
    'ksy' =>
    array (
      't' =>
      array (
        0 => 'text/x-kaitai-struct',
      ),
    ),
    'kt' =>
    array (
      't' =>
      array (
        0 => 'text/x-kotlin',
      ),
    ),
    'ktf' =>
    array (
      't' =>
      array (
        0 => 'application/x-kudesigner',
      ),
    ),
    'ktr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kahootz',
      ),
    ),
    'ktx' =>
    array (
      't' =>
      array (
        0 => 'image/ktx',
      ),
    ),
    'ktx2' =>
    array (
      't' =>
      array (
        0 => 'image/ktx2',
      ),
    ),
    'ktz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kahootz',
      ),
    ),
    'kud' =>
    array (
      't' =>
      array (
        0 => 'application/x-kugar',
      ),
    ),
    'kut' =>
    array (
      't' =>
      array (
        0 => 'application/x-kudesigner',
      ),
    ),
    'kwd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kword',
        1 => 'application/x-kword',
      ),
    ),
    'kwt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kde.kword',
        1 => 'application/x-kword',
      ),
    ),
    'la' =>
    array (
      't' =>
      array (
        0 => 'application/x-shared-library-la',
      ),
    ),
    'lasxml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.las.las+xml',
      ),
    ),
    'latex' =>
    array (
      't' =>
      array (
        0 => 'application/x-latex',
        1 => 'text/x-tex',
      ),
    ),
    'lbd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.llamagraphics.life-balance.desktop',
      ),
    ),
    'lbe' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.llamagraphics.life-balance.exchange+xml',
      ),
    ),
    'lbm' =>
    array (
      't' =>
      array (
        0 => 'image/x-ilbm',
      ),
    ),
    'ldif' =>
    array (
      't' =>
      array (
        0 => 'text/x-ldif',
      ),
    ),
    'les' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hhe.lesson-player',
      ),
    ),
    'lha' =>
    array (
      't' =>
      array (
        0 => 'application/x-lha',
      ),
    ),
    'lhs' =>
    array (
      't' =>
      array (
        0 => 'text/x-literate-haskell',
      ),
    ),
    'lhz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lhz',
      ),
    ),
    'lib' =>
    array (
      't' =>
      array (
        0 => 'application/x-archive',
      ),
    ),
    'link66' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.route66.link66+xml',
      ),
    ),
    'lisp' =>
    array (
      't' =>
      array (
        0 => 'text/x-common-lisp',
      ),
    ),
    'list' =>
    array (
      't' =>
      array (
        0 => 'text/plain',
      ),
    ),
    'list3820' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ibm.modcap',
      ),
    ),
    'listafp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ibm.modcap',
      ),
    ),
    'lmdb' =>
    array (
      't' =>
      array (
        0 => 'application/x-lmdb',
      ),
    ),
    'lnk' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-shortcut',
      ),
    ),
    'lnx' =>
    array (
      't' =>
      array (
        0 => 'application/x-atari-lynx-rom',
      ),
    ),
    'loas' =>
    array (
      't' =>
      array (
        0 => 'audio/usac',
      ),
    ),
    'log' =>
    array (
      't' =>
      array (
        0 => 'text/plain',
        1 => 'text/x-log',
      ),
    ),
    'log.sf3' =>
    array (
      't' =>
      array (
        0 => 'application/x.sf3-log',
      ),
    ),
    'lostxml' =>
    array (
      't' =>
      array (
        0 => 'application/lost+xml',
      ),
    ),
    'lrc' =>
    array (
      't' =>
      array (
        0 => 'text/x-lrc',
      ),
    ),
    'lrf' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
        1 => 'video/mp4',
        2 => 'application/x-sony-bbeb',
      ),
    ),
    'lrm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-lrm',
      ),
    ),
    'lrv' =>
    array (
      't' =>
      array (
        0 => 'video/mp4',
      ),
    ),
    'lrz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lrzip',
      ),
    ),
    'ltf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.frogans.ltf',
      ),
    ),
    'ltx' =>
    array (
      't' =>
      array (
        0 => 'text/x-tex',
      ),
    ),
    'lua' =>
    array (
      't' =>
      array (
        0 => 'text/x-lua',
      ),
    ),
    'lvp' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.lucent.voice',
      ),
    ),
    'lwo' =>
    array (
      't' =>
      array (
        0 => 'image/x-lwo',
      ),
    ),
    'lwob' =>
    array (
      't' =>
      array (
        0 => 'image/x-lwo',
      ),
    ),
    'lwp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-wordpro',
      ),
    ),
    'lws' =>
    array (
      't' =>
      array (
        0 => 'image/x-lws',
      ),
    ),
    'ly' =>
    array (
      't' =>
      array (
        0 => 'text/x-lilypond',
      ),
    ),
    'lyx' =>
    array (
      't' =>
      array (
        0 => 'application/x-lyx',
      ),
    ),
    'lz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lzip',
      ),
    ),
    'lz4' =>
    array (
      't' =>
      array (
        0 => 'application/x-lz4',
      ),
    ),
    'lzh' =>
    array (
      't' =>
      array (
        0 => 'application/x-lha',
      ),
    ),
    'lzma' =>
    array (
      't' =>
      array (
        0 => 'application/x-lzma',
      ),
    ),
    'lzo' =>
    array (
      't' =>
      array (
        0 => 'application/x-lzop',
      ),
    ),
    'm' =>
    array (
      't' =>
      array (
        0 => 'text/x-objcsrc',
        1 => 'text/x-matlab',
      ),
    ),
    'm13' =>
    array (
      't' =>
      array (
        0 => 'application/x-msmediaview',
      ),
    ),
    'm14' =>
    array (
      't' =>
      array (
        0 => 'application/x-msmediaview',
      ),
    ),
    'm15' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mod',
      ),
    ),
    'm1u' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.mpegurl',
      ),
    ),
    'm1v' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'm21' =>
    array (
      't' =>
      array (
        0 => 'application/mp21',
      ),
    ),
    'm2a' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'm2t' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
      ),
    ),
    'm2ts' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
      ),
    ),
    'm2v' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'm3a' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'm3u' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mpegurl',
        1 => 'application/vnd.apple.mpegurl',
      ),
    ),
    'm3u8' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.mpegurl',
        1 => 'audio/x-mpegurl',
      ),
    ),
    'm4' =>
    array (
      't' =>
      array (
        0 => 'application/x-m4',
      ),
    ),
    'm4a' =>
    array (
      't' =>
      array (
        0 => 'audio/mp4',
      ),
    ),
    'm4b' =>
    array (
      't' =>
      array (
        0 => 'audio/x-m4b',
      ),
    ),
    'm4r' =>
    array (
      't' =>
      array (
        0 => 'audio/x-m4r',
      ),
    ),
    'm4u' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.mpegurl',
      ),
    ),
    'm4v' =>
    array (
      't' =>
      array (
        0 => 'video/mp4',
      ),
    ),
    'm7' =>
    array (
      't' =>
      array (
        0 => 'application/x-thomson-cartridge-memo7',
      ),
    ),
    'ma' =>
    array (
      't' =>
      array (
        0 => 'application/mathematica',
      ),
    ),
    'mab' =>
    array (
      't' =>
      array (
        0 => 'application/x-markaby',
      ),
    ),
    'mads' =>
    array (
      't' =>
      array (
        0 => 'application/mads+xml',
      ),
    ),
    'mag' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ecowin.chart',
      ),
    ),
    'mak' =>
    array (
      't' =>
      array (
        0 => 'text/x-makefile',
      ),
    ),
    'maker' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.framemaker',
      ),
    ),
    'man' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
        1 => 'application/x-troff-man',
      ),
    ),
    'manifest' =>
    array (
      't' =>
      array (
        0 => 'text/cache-manifest',
      ),
    ),
    'mar' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
      ),
    ),
    'markdown' =>
    array (
      't' =>
      array (
        0 => 'text/markdown',
      ),
    ),
    'mathml' =>
    array (
      't' =>
      array (
        0 => 'application/mathml+xml',
      ),
    ),
    'mb' =>
    array (
      't' =>
      array (
        0 => 'application/mathematica',
      ),
    ),
    'mbk' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mobius.mbk',
      ),
    ),
    'mbox' =>
    array (
      't' =>
      array (
        0 => 'application/mbox',
      ),
    ),
    'mbtiles' =>
    array (
      't' =>
      array (
        0 => 'application/x-mbtiles',
      ),
    ),
    'mc1' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.medcalcdata',
      ),
    ),
    'mc2' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.senx.warpscript',
      ),
    ),
    'mcd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mcd',
      ),
    ),
    'mcfunction' =>
    array (
      't' =>
      array (
        0 => 'text/mcfunction',
      ),
    ),
    'mcschema' =>
    array (
      't' =>
      array (
        0 => 'text/mcschema',
      ),
    ),
    'mcurl' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.curl.mcurl',
      ),
    ),
    'md' =>
    array (
      't' =>
      array (
        0 => 'text/markdown',
        1 => 'application/x-sega-pico-rom',
        2 => 'application/x-genesis-rom',
      ),
    ),
    'mdb' =>
    array (
      't' =>
      array (
        0 => 'application/x-lmdb',
        1 => 'application/vnd.ms-access',
      ),
    ),
    'mdc' =>
    array (
      't' =>
      array (
        0 => 'image/x-minolta-mdc',
      ),
    ),
    'mdf' =>
    array (
      't' =>
      array (
        0 => 'application/x-alcohol-120-cd-image',
        1 => 'application/x-sega-cd-rom',
        2 => 'application/x-saturn-rom',
        3 => 'application/x-dreamcast-rom',
      ),
    ),
    'mdi' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.ms-modi',
      ),
    ),
    'mdr' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-mdr',
      ),
    ),
    'mds' =>
    array (
      't' =>
      array (
        0 => 'application/x-mds',
      ),
    ),
    'mdx' =>
    array (
      't' =>
      array (
        0 => 'application/x-genesis-32x-rom',
      ),
    ),
    'me' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
        1 => 'text/x-troff-me',
      ),
    ),
    'med' =>
    array (
      't' =>
      array (
        0 => 'audio/x-med',
      ),
    ),
    'mef' =>
    array (
      't' =>
      array (
        0 => 'image/x-mamiya-mef',
      ),
    ),
    'mermaid' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mermaid',
      ),
    ),
    'mesh' =>
    array (
      't' =>
      array (
        0 => 'model/mesh',
      ),
    ),
    'meta4' =>
    array (
      't' =>
      array (
        0 => 'application/metalink4+xml',
      ),
    ),
    'metainfo.xml' =>
    array (
      't' =>
      array (
        0 => 'application/x-freedesktop-appstream-component',
      ),
    ),
    'metalink' =>
    array (
      't' =>
      array (
        0 => 'application/metalink+xml',
      ),
    ),
    'mets' =>
    array (
      't' =>
      array (
        0 => 'application/mets+xml',
      ),
    ),
    'mfm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mfmp',
      ),
    ),
    'mft' =>
    array (
      't' =>
      array (
        0 => 'application/rpki-manifest',
      ),
    ),
    'mgp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.osgeo.mapguide.package',
        1 => 'application/x-magicpoint',
      ),
    ),
    'mgt' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-mgt',
      ),
    ),
    'mgz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.proteus.magazine',
      ),
    ),
    'mht' =>
    array (
      't' =>
      array (
        0 => 'application/x-mimearchive',
      ),
    ),
    'mhtml' =>
    array (
      't' =>
      array (
        0 => 'application/x-mimearchive',
      ),
    ),
    'mid' =>
    array (
      't' =>
      array (
        0 => 'audio/midi',
      ),
    ),
    'midi' =>
    array (
      't' =>
      array (
        0 => 'audio/midi',
      ),
    ),
    'mie' =>
    array (
      't' =>
      array (
        0 => 'application/x-mie',
      ),
    ),
    'mif' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mif',
        1 => 'application/x-mif',
        2 => 'application/x-mapinfo-mif',
      ),
    ),
    'mime' =>
    array (
      't' =>
      array (
        0 => 'message/rfc822',
      ),
    ),
    'minipsf' =>
    array (
      't' =>
      array (
        0 => 'audio/x-minipsf',
      ),
    ),
    'mj2' =>
    array (
      't' =>
      array (
        0 => 'video/mj2',
      ),
    ),
    'mjp2' =>
    array (
      't' =>
      array (
        0 => 'video/mj2',
      ),
    ),
    'mjpeg' =>
    array (
      't' =>
      array (
        0 => 'video/x-mjpeg',
      ),
    ),
    'mjpg' =>
    array (
      't' =>
      array (
        0 => 'video/x-mjpeg',
      ),
    ),
    'mjs' =>
    array (
      't' =>
      array (
        0 => 'text/javascript',
      ),
    ),
    'mk' =>
    array (
      't' =>
      array (
        0 => 'text/x-makefile',
      ),
    ),
    'mk3d' =>
    array (
      't' =>
      array (
        0 => 'video/x-matroska',
        1 => 'video/matroska-3d',
      ),
    ),
    'mka' =>
    array (
      't' =>
      array (
        0 => 'audio/x-matroska',
        1 => 'audio/matroska',
      ),
    ),
    'mkd' =>
    array (
      't' =>
      array (
        0 => 'text/markdown',
      ),
    ),
    'mks' =>
    array (
      't' =>
      array (
        0 => 'video/x-matroska',
      ),
    ),
    'mkv' =>
    array (
      't' =>
      array (
        0 => 'video/x-matroska',
        1 => 'video/matroska',
      ),
    ),
    'ml' =>
    array (
      't' =>
      array (
        0 => 'text/x-ocaml',
      ),
    ),
    'mli' =>
    array (
      't' =>
      array (
        0 => 'text/x-ocaml',
      ),
    ),
    'mlp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dolby.mlp',
      ),
    ),
    'mm' =>
    array (
      't' =>
      array (
        0 => 'text/x-objc++src',
        1 => 'text/x-troff-mm',
      ),
    ),
    'mmd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.chipnuts.karaoke-mmd',
        1 => 'application/vnd.mermaid',
      ),
    ),
    'mmdb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.maxmind.maxmind-db',
      ),
    ),
    'mmf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.smaf',
      ),
    ),
    'mml' =>
    array (
      't' =>
      array (
        0 => 'application/mathml+xml',
      ),
    ),
    'mmr' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.fujixerox.edmics-mmr',
      ),
    ),
    'mng' =>
    array (
      't' =>
      array (
        0 => 'video/x-mng',
      ),
    ),
    'mny' =>
    array (
      't' =>
      array (
        0 => 'application/x-msmoney',
      ),
    ),
    'mo' =>
    array (
      't' =>
      array (
        0 => 'application/x-gettext-translation',
        1 => 'text/x-modelica',
      ),
    ),
    'mo3' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mo3',
      ),
    ),
    'mobi' =>
    array (
      't' =>
      array (
        0 => 'application/x-mobipocket-ebook',
      ),
    ),
    'moc' =>
    array (
      't' =>
      array (
        0 => 'text/x-moc',
      ),
    ),
    'mod' =>
    array (
      't' =>
      array (
        0 => 'application/x-object',
        1 => 'audio/x-mod',
      ),
    ),
    'mod.sf3' =>
    array (
      't' =>
      array (
        0 => 'model/x.sf3',
      ),
    ),
    'mods' =>
    array (
      't' =>
      array (
        0 => 'application/mods+xml',
      ),
    ),
    'mof' =>
    array (
      't' =>
      array (
        0 => 'text/x-mof',
      ),
    ),
    'moov' =>
    array (
      't' =>
      array (
        0 => 'video/quicktime',
      ),
    ),
    'mos' =>
    array (
      't' =>
      array (
        0 => 'image/x-leaf-mos',
      ),
    ),
    'mount' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'mov' =>
    array (
      't' =>
      array (
        0 => 'video/quicktime',
      ),
    ),
    'movie' =>
    array (
      't' =>
      array (
        0 => 'video/x-sgi-movie',
      ),
    ),
    'mp+' =>
    array (
      't' =>
      array (
        0 => 'audio/x-musepack',
      ),
    ),
    'mp2' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
        1 => 'audio/mp2',
        2 => 'video/mpeg',
      ),
    ),
    'mp21' =>
    array (
      't' =>
      array (
        0 => 'application/mp21',
      ),
    ),
    'mp2a' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'mp3' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'mp4' =>
    array (
      't' =>
      array (
        0 => 'video/mp4',
      ),
    ),
    'mp4a' =>
    array (
      't' =>
      array (
        0 => 'audio/mp4',
      ),
    ),
    'mp4s' =>
    array (
      't' =>
      array (
        0 => 'application/mp4',
      ),
    ),
    'mp4v' =>
    array (
      't' =>
      array (
        0 => 'video/mp4',
      ),
    ),
    'mpc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mophun.certificate',
        1 => 'audio/x-musepack',
      ),
    ),
    'mpe' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'mpeg' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'mpg' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'mpg4' =>
    array (
      't' =>
      array (
        0 => 'video/mp4',
      ),
    ),
    'mpga' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'mpkg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.installer+xml',
      ),
    ),
    'mpl' =>
    array (
      't' =>
      array (
        0 => 'text/x-mpl2',
        1 => 'video/mp2t',
      ),
    ),
    'mpls' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
      ),
    ),
    'mpm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.blueice.multipass',
      ),
    ),
    'mpn' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mophun.application',
      ),
    ),
    'mpp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-project',
        1 => 'audio/x-musepack',
      ),
    ),
    'mpt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-project',
      ),
    ),
    'mpv.edl' =>
    array (
      't' =>
      array (
        0 => 'application/x-mpv-edl',
      ),
    ),
    'mpy' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ibm.minipay',
      ),
    ),
    'mqy' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mobius.mqy',
      ),
    ),
    'mrc' =>
    array (
      't' =>
      array (
        0 => 'application/marc',
      ),
    ),
    'mrcx' =>
    array (
      't' =>
      array (
        0 => 'application/marcxml+xml',
      ),
    ),
    'mrl' =>
    array (
      't' =>
      array (
        0 => 'text/x-mrml',
      ),
    ),
    'mrml' =>
    array (
      't' =>
      array (
        0 => 'text/x-mrml',
      ),
    ),
    'mrpack' =>
    array (
      't' =>
      array (
        0 => 'application/x-modrinth-modpack+zip',
      ),
    ),
    'mrw' =>
    array (
      't' =>
      array (
        0 => 'image/x-minolta-mrw',
      ),
    ),
    'ms' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
        1 => 'text/x-troff-ms',
      ),
    ),
    'mscml' =>
    array (
      't' =>
      array (
        0 => 'application/mediaservercontrol+xml',
      ),
    ),
    'mseed' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fdsn.mseed',
      ),
    ),
    'mseq' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mseq',
      ),
    ),
    'msf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.epson.msf',
      ),
    ),
    'msg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-outlook',
      ),
    ),
    'msh' =>
    array (
      't' =>
      array (
        0 => 'model/mesh',
      ),
    ),
    'msi' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
        1 => 'application/x-msi',
      ),
    ),
    'msix' =>
    array (
      't' =>
      array (
        0 => 'application/msix',
      ),
    ),
    'msixbundle' =>
    array (
      't' =>
      array (
        0 => 'application/msixbundle',
      ),
    ),
    'msl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mobius.msl',
      ),
    ),
    'msod' =>
    array (
      't' =>
      array (
        0 => 'image/x-msod',
      ),
    ),
    'msp' =>
    array (
      't' =>
      array (
        0 => 'application/microsoftpatch',
      ),
    ),
    'msty' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.muvee.style',
      ),
    ),
    'msu' =>
    array (
      't' =>
      array (
        0 => 'application/microsoftupdate',
      ),
    ),
    'msx' =>
    array (
      't' =>
      array (
        0 => 'application/x-msx-rom',
      ),
    ),
    'mtl' =>
    array (
      't' =>
      array (
        0 => 'model/mtl',
      ),
    ),
    'mtm' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mtm',
      ),
    ),
    'mts' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
        1 => 'application/typescript',
      ),
    ),
    'mup' =>
    array (
      't' =>
      array (
        0 => 'text/x-mup',
      ),
    ),
    'mus' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.musician',
      ),
    ),
    'musicxml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.recordare.musicxml+xml',
      ),
    ),
    'mvb' =>
    array (
      't' =>
      array (
        0 => 'application/x-msmediaview',
      ),
    ),
    'mvt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mapbox-vector-tile',
      ),
    ),
    'mwf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mfer',
      ),
    ),
    'mxf' =>
    array (
      't' =>
      array (
        0 => 'application/mxf',
      ),
    ),
    'mxl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.recordare.musicxml',
      ),
    ),
    'mxmf' =>
    array (
      't' =>
      array (
        0 => 'audio/mobile-xmf',
      ),
    ),
    'mxml' =>
    array (
      't' =>
      array (
        0 => 'application/xv+xml',
      ),
    ),
    'mxs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.triscape.mxs',
      ),
    ),
    'mxu' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.mpegurl',
      ),
    ),
    'mxx' =>
    array (
      't' =>
      array (
        0 => 'text/x-c++src',
      ),
    ),
    'n-gage' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nokia.n-gage.symbian.install',
      ),
    ),
    'n3' =>
    array (
      't' =>
      array (
        0 => 'text/n3',
      ),
    ),
    'n64' =>
    array (
      't' =>
      array (
        0 => 'application/x-n64-rom',
      ),
    ),
    'nb' =>
    array (
      't' =>
      array (
        0 => 'application/mathematica',
      ),
    ),
    'nbp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wolfram.player',
      ),
    ),
    'nc' =>
    array (
      't' =>
      array (
        0 => 'application/x-netcdf',
      ),
    ),
    'ncx' =>
    array (
      't' =>
      array (
        0 => 'application/x-dtbncx+xml',
      ),
    ),
    'nds' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nintendo.nitro.rom',
      ),
    ),
    'nef' =>
    array (
      't' =>
      array (
        0 => 'image/x-nikon-nef',
      ),
    ),
    'nes' =>
    array (
      't' =>
      array (
        0 => 'application/x-nes-rom',
      ),
    ),
    'nez' =>
    array (
      't' =>
      array (
        0 => 'application/x-nes-rom',
      ),
    ),
    'nfo' =>
    array (
      't' =>
      array (
        0 => 'text/x-nfo',
      ),
    ),
    'ngc' =>
    array (
      't' =>
      array (
        0 => 'application/x-neo-geo-pocket-color-rom',
      ),
    ),
    'ngdat' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nokia.n-gage.data',
      ),
    ),
    'ngp' =>
    array (
      't' =>
      array (
        0 => 'application/x-neo-geo-pocket-rom',
      ),
    ),
    'nim' =>
    array (
      't' =>
      array (
        0 => 'text/x-nim',
      ),
    ),
    'nimble' =>
    array (
      't' =>
      array (
        0 => 'text/x-nimscript',
      ),
    ),
    'nims' =>
    array (
      't' =>
      array (
        0 => 'text/x-nimscript',
      ),
    ),
    'nitf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nitf',
      ),
    ),
    'nix' =>
    array (
      't' =>
      array (
        0 => 'text/x-nix',
      ),
    ),
    'nlu' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.neurolanguage.nlu',
      ),
    ),
    'nml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.enliven',
      ),
    ),
    'nnd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.noblenet-directory',
      ),
    ),
    'nns' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.noblenet-sealer',
      ),
    ),
    'nnw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.noblenet-web',
      ),
    ),
    'not' =>
    array (
      't' =>
      array (
        0 => 'text/x-mup',
      ),
    ),
    'npx' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.net-fpx',
      ),
    ),
    'nrg' =>
    array (
      't' =>
      array (
        0 => 'application/x-nrg',
      ),
    ),
    'nrw' =>
    array (
      't' =>
      array (
        0 => 'image/x-nikon-nrw',
      ),
    ),
    'nsc' =>
    array (
      't' =>
      array (
        0 => 'application/x-conference',
        1 => 'application/x-netshow-channel',
      ),
    ),
    'nsf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-notes',
      ),
    ),
    'nsh' =>
    array (
      't' =>
      array (
        0 => 'text/x-nsis',
      ),
    ),
    'nsi' =>
    array (
      't' =>
      array (
        0 => 'text/x-nsis',
      ),
    ),
    'nst' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mod',
      ),
    ),
    'nsv' =>
    array (
      't' =>
      array (
        0 => 'video/x-nsv',
      ),
    ),
    'ntar' =>
    array (
      't' =>
      array (
        0 => 'application/x-pcapng',
      ),
    ),
    'ntf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nitf',
      ),
    ),
    'nu' =>
    array (
      't' =>
      array (
        0 => 'application/x-nuscript',
      ),
    ),
    'numbers' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.numbers',
      ),
    ),
    'nx' =>
    array (
      't' =>
      array (
        0 => 'application/x-lowresnx-program',
      ),
    ),
    'nzb' =>
    array (
      't' =>
      array (
        0 => 'application/x-nzb',
      ),
    ),
    'o' =>
    array (
      't' =>
      array (
        0 => 'application/x-coff',
        1 => 'application/x-object',
      ),
    ),
    'oa2' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujitsu.oasys2',
      ),
    ),
    'oa3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujitsu.oasys3',
      ),
    ),
    'oas' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujitsu.oasys',
      ),
    ),
    'obd' =>
    array (
      't' =>
      array (
        0 => 'application/x-msbinder',
      ),
    ),
    'obj' =>
    array (
      't' =>
      array (
        0 => 'application/x-tgif',
        1 => 'application/x-coff',
        2 => 'model/obj',
      ),
    ),
    'ocl' =>
    array (
      't' =>
      array (
        0 => 'text/x-ocl',
      ),
    ),
    'ocx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'oda' =>
    array (
      't' =>
      array (
        0 => 'application/oda',
      ),
    ),
    'odb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.base',
      ),
    ),
    'odc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.chart',
      ),
    ),
    'odf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.formula',
      ),
    ),
    'odft' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.formula-template',
      ),
    ),
    'odg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.graphics',
      ),
    ),
    'odi' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.image',
      ),
    ),
    'odm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.text-master',
      ),
    ),
    'odp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.presentation',
      ),
    ),
    'ods' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.spreadsheet',
      ),
    ),
    'odt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.text',
      ),
    ),
    'oft' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-outlook',
      ),
    ),
    'oga' =>
    array (
      't' =>
      array (
        0 => 'audio/ogg',
        1 => 'audio/vorbis',
        2 => 'audio/x-flac+ogg',
        3 => 'audio/x-speex+ogg',
      ),
    ),
    'ogg' =>
    array (
      't' =>
      array (
        0 => 'audio/ogg',
        1 => 'video/ogg',
        2 => 'audio/vorbis',
        3 => 'audio/x-flac+ogg',
        4 => 'audio/x-speex+ogg',
        5 => 'video/x-theora+ogg',
      ),
    ),
    'ogm' =>
    array (
      't' =>
      array (
        0 => 'video/x-ogm+ogg',
      ),
    ),
    'ogv' =>
    array (
      't' =>
      array (
        0 => 'video/ogg',
      ),
    ),
    'ogx' =>
    array (
      't' =>
      array (
        0 => 'application/ogg',
      ),
    ),
    'old' =>
    array (
      't' =>
      array (
        0 => 'application/x-trash',
      ),
    ),
    'oleo' =>
    array (
      't' =>
      array (
        0 => 'application/x-oleo',
      ),
    ),
    'omdoc' =>
    array (
      't' =>
      array (
        0 => 'application/omdoc+xml',
      ),
    ),
    'onepkg' =>
    array (
      't' =>
      array (
        0 => 'application/onenote',
      ),
    ),
    'onetmp' =>
    array (
      't' =>
      array (
        0 => 'application/onenote',
      ),
    ),
    'onetoc' =>
    array (
      't' =>
      array (
        0 => 'application/onenote',
      ),
    ),
    'onetoc2' =>
    array (
      't' =>
      array (
        0 => 'application/onenote',
      ),
    ),
    'ooc' =>
    array (
      't' =>
      array (
        0 => 'text/x-ooc',
      ),
    ),
    'openvpn' =>
    array (
      't' =>
      array (
        0 => 'application/x-openvpn-profile',
      ),
    ),
    'opf' =>
    array (
      't' =>
      array (
        0 => 'application/oebps-package+xml',
      ),
    ),
    'opml' =>
    array (
      't' =>
      array (
        0 => 'text/x-opml+xml',
      ),
    ),
    'oprc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.palm',
      ),
    ),
    'opus' =>
    array (
      't' =>
      array (
        0 => 'audio/ogg',
        1 => 'audio/x-opus+ogg',
      ),
    ),
    'ora' =>
    array (
      't' =>
      array (
        0 => 'image/openraster',
      ),
    ),
    'orf' =>
    array (
      't' =>
      array (
        0 => 'image/x-olympus-orf',
      ),
    ),
    'org' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-organizer',
        1 => 'text/org',
      ),
    ),
    'osc' =>
    array (
      't' =>
      array (
        0 => 'application/x-openstreetmap-change+xml',
      ),
    ),
    'osc.xml' =>
    array (
      't' =>
      array (
        0 => 'application/x-openstreetmap-change+xml',
      ),
    ),
    'osf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yamaha.openscoreformat',
      ),
    ),
    'osfpvg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yamaha.openscoreformat.osfpvg+xml',
      ),
    ),
    'osh' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openstreetmap.data+xml',
      ),
    ),
    'osm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openstreetmap.data+xml',
      ),
    ),
    'osm.xml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openstreetmap.data+xml',
      ),
    ),
    'otc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.chart-template',
      ),
    ),
    'otf' =>
    array (
      't' =>
      array (
        0 => 'font/otf',
        1 => 'application/vnd.oasis.opendocument.formula-template',
      ),
    ),
    'otg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.graphics-template',
      ),
    ),
    'oth' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.text-web',
      ),
    ),
    'oti' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.image-template',
      ),
    ),
    'otm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.text-master-template',
      ),
    ),
    'otp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.presentation-template',
      ),
    ),
    'ots' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.spreadsheet-template',
      ),
    ),
    'ott' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.text-template',
      ),
    ),
    'ova' =>
    array (
      't' =>
      array (
        0 => 'application/ovf',
      ),
    ),
    'ovpn' =>
    array (
      't' =>
      array (
        0 => 'application/x-openvpn-profile',
      ),
    ),
    'owl' =>
    array (
      't' =>
      array (
        0 => 'application/rdf+xml',
      ),
    ),
    'owx' =>
    array (
      't' =>
      array (
        0 => 'application/owl+xml',
      ),
    ),
    'oxps' =>
    array (
      't' =>
      array (
        0 => 'application/oxps',
      ),
    ),
    'oxt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openofficeorg.extension',
      ),
    ),
    'p' =>
    array (
      't' =>
      array (
        0 => 'text/x-pascal',
      ),
    ),
    'p10' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs10',
      ),
    ),
    'p12' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs12',
      ),
    ),
    'p6' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'p65' =>
    array (
      't' =>
      array (
        0 => 'application/x-pagemaker',
      ),
    ),
    'p7' =>
    array (
      't' =>
      array (
        0 => 'image/x-xv-thumbnail',
      ),
    ),
    'p7b' =>
    array (
      't' =>
      array (
        0 => 'application/x-pkcs7-certificates',
      ),
    ),
    'p7c' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs7-mime',
      ),
    ),
    'p7m' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs7-mime',
      ),
    ),
    'p7r' =>
    array (
      't' =>
      array (
        0 => 'application/x-pkcs7-certreqresp',
      ),
    ),
    'p7s' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs7-signature',
      ),
    ),
    'p7z' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs7-mime',
      ),
    ),
    'p8' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs8',
        1 => 'application/x-pico8-source',
      ),
    ),
    'p8.rom' =>
    array (
      't' =>
      array (
        0 => 'application/x-pico8-rom',
      ),
    ),
    'p8e' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs8-encrypted',
      ),
    ),
    'pac' =>
    array (
      't' =>
      array (
        0 => 'application/x-ns-proxy-autoconfig',
      ),
    ),
    'pack' =>
    array (
      't' =>
      array (
        0 => 'application/x-java-pack200',
      ),
    ),
    'pages' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.pages',
      ),
    ),
    'pak' =>
    array (
      't' =>
      array (
        0 => 'application/x-pak',
      ),
    ),
    'pam' =>
    array (
      't' =>
      array (
        0 => 'image/x-portable-arbitrarymap',
      ),
    ),
    'par2' =>
    array (
      't' =>
      array (
        0 => 'application/x-par2',
      ),
    ),
    'parquet' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apache.parquet',
      ),
    ),
    'part' =>
    array (
      't' =>
      array (
        0 => 'application/x-partial-download',
      ),
    ),
    'pas' =>
    array (
      't' =>
      array (
        0 => 'text/x-pascal',
      ),
    ),
    'pat' =>
    array (
      't' =>
      array (
        0 => 'image/x-gimp-pat',
      ),
    ),
    'patch' =>
    array (
      't' =>
      array (
        0 => 'text/x-patch',
      ),
    ),
    'path' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'paw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.pawaafile',
      ),
    ),
    'pbd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.powerbuilder6',
      ),
    ),
    'pbm' =>
    array (
      't' =>
      array (
        0 => 'image/x-portable-bitmap',
      ),
    ),
    'pbtxt' =>
    array (
      't' =>
      array (
        0 => 'text/x-protobuf-text',
      ),
    ),
    'pcap' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.tcpdump.pcap',
      ),
    ),
    'pcapng' =>
    array (
      't' =>
      array (
        0 => 'application/x-pcapng',
      ),
    ),
    'pcd' =>
    array (
      't' =>
      array (
        0 => 'image/x-photo-cd',
      ),
    ),
    'pce' =>
    array (
      't' =>
      array (
        0 => 'application/x-pc-engine-rom',
      ),
    ),
    'pcf' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-pcf',
        1 => 'application/x-cisco-vpn-settings',
      ),
    ),
    'pcf.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-pcf',
      ),
    ),
    'pcf.z' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-pcf',
      ),
    ),
    'pcl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hp-pcl',
      ),
    ),
    'pclm' =>
    array (
      't' =>
      array (
        0 => 'application/pclm',
      ),
    ),
    'pclxl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hp-pclxl',
      ),
    ),
    'pct' =>
    array (
      't' =>
      array (
        0 => 'image/x-pict',
      ),
    ),
    'pcurl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.curl.pcurl',
      ),
    ),
    'pcx' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.zbrush.pcx',
      ),
    ),
    'pdb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.palm',
        1 => 'application/prs.plucker',
        2 => 'application/x-aportisdoc',
        3 => 'chemical/x-pdb',
        4 => 'application/x-ms-pdb',
      ),
    ),
    'pdc' =>
    array (
      't' =>
      array (
        0 => 'application/x-aportisdoc',
      ),
    ),
    'pdf' =>
    array (
      't' =>
      array (
        0 => 'application/pdf',
      ),
    ),
    'pdf.bz2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzpdf',
      ),
    ),
    'pdf.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-gzpdf',
      ),
    ),
    'pdf.lz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lzpdf',
      ),
    ),
    'pdf.xz' =>
    array (
      't' =>
      array (
        0 => 'application/x-xzpdf',
      ),
    ),
    'pef' =>
    array (
      't' =>
      array (
        0 => 'image/x-pentax-pef',
      ),
    ),
    'pem' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs7-mime',
        1 => 'application/pkcs7-signature',
        2 => 'application/pkcs8',
        3 => 'application/pkcs8-encrypted',
        4 => 'application/pkcs10',
        5 => 'application/pkix-cert',
        6 => 'application/pkix-crl',
        7 => 'application/x-pkcs7-certificates',
        8 => 'application/pkcs12',
        9 => 'application/x-x509-ca-cert',
      ),
    ),
    'perl' =>
    array (
      't' =>
      array (
        0 => 'application/x-perl',
      ),
    ),
    'pfa' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-type1',
      ),
    ),
    'pfb' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-type1',
      ),
    ),
    'pfm' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-type1',
        1 => 'image/x-pfm',
      ),
    ),
    'pfr' =>
    array (
      't' =>
      array (
        0 => 'application/font-tdpfr',
      ),
    ),
    'pfx' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs12',
      ),
    ),
    'pgm' =>
    array (
      't' =>
      array (
        0 => 'image/x-portable-graymap',
      ),
    ),
    'pgn' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.chess-pgn',
      ),
    ),
    'pgp' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-encrypted',
        1 => 'application/pgp-keys',
        2 => 'application/pgp-signature',
      ),
    ),
    'phm' =>
    array (
      't' =>
      array (
        0 => 'image/x-phm',
      ),
    ),
    'php' =>
    array (
      't' =>
      array (
        0 => 'application/x-php',
      ),
    ),
    'php3' =>
    array (
      't' =>
      array (
        0 => 'application/x-php',
      ),
    ),
    'php4' =>
    array (
      't' =>
      array (
        0 => 'application/x-php',
      ),
    ),
    'php5' =>
    array (
      't' =>
      array (
        0 => 'application/x-php',
      ),
    ),
    'phps' =>
    array (
      't' =>
      array (
        0 => 'application/x-php',
      ),
    ),
    'phtml' =>
    array (
      't' =>
      array (
        0 => 'application/x-php',
      ),
    ),
    'phys.sf3' =>
    array (
      't' =>
      array (
        0 => 'model/x.sf3-physics',
      ),
    ),
    'pic' =>
    array (
      't' =>
      array (
        0 => 'image/x-pict',
        1 => 'image/vnd.radiance',
      ),
    ),
    'pickle' =>
    array (
      't' =>
      array (
        0 => 'application/x-python-pickle',
      ),
    ),
    'pict' =>
    array (
      't' =>
      array (
        0 => 'image/x-pict',
      ),
    ),
    'pict1' =>
    array (
      't' =>
      array (
        0 => 'image/x-pict',
      ),
    ),
    'pict2' =>
    array (
      't' =>
      array (
        0 => 'image/x-pict',
      ),
    ),
    'pk' =>
    array (
      't' =>
      array (
        0 => 'application/x-tex-pk',
      ),
    ),
    'pkg' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
        1 => 'application/x-xar',
      ),
    ),
    'pki' =>
    array (
      't' =>
      array (
        0 => 'application/pkixcmp',
      ),
    ),
    'pkipath' =>
    array (
      't' =>
      array (
        0 => 'application/pkix-pkipath',
      ),
    ),
    'pkpass' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.pkpass',
      ),
    ),
    'pkpasses' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.pkpasses',
      ),
    ),
    'pkr' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-keys',
      ),
    ),
    'pl' =>
    array (
      't' =>
      array (
        0 => 'application/x-perl',
      ),
    ),
    'pl6' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'pla' =>
    array (
      't' =>
      array (
        0 => 'audio/x-iriver-pla',
      ),
    ),
    'plb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.3gpp.pic-bw-large',
      ),
    ),
    'plc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mobius.plc',
      ),
    ),
    'plf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.pocketlearn',
      ),
    ),
    'pln' =>
    array (
      't' =>
      array (
        0 => 'application/x-planperfect',
      ),
    ),
    'pls' =>
    array (
      't' =>
      array (
        0 => 'application/pls+xml',
        1 => 'audio/x-scpls',
      ),
    ),
    'pm' =>
    array (
      't' =>
      array (
        0 => 'application/x-perl',
        1 => 'application/x-pagemaker',
      ),
    ),
    'pm6' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
        1 => 'application/x-pagemaker',
      ),
    ),
    'pmd' =>
    array (
      't' =>
      array (
        0 => 'application/x-pagemaker',
      ),
    ),
    'pml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ctc-posml',
      ),
    ),
    'pmtiles' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.pmtiles',
      ),
    ),
    'png' =>
    array (
      't' =>
      array (
        0 => 'image/png',
        1 => 'image/apng',
      ),
    ),
    'pnm' =>
    array (
      't' =>
      array (
        0 => 'image/x-portable-anymap',
      ),
    ),
    'pntg' =>
    array (
      't' =>
      array (
        0 => 'image/x-macpaint',
      ),
    ),
    'po' =>
    array (
      't' =>
      array (
        0 => 'text/x-gettext-translation',
      ),
    ),
    'pod' =>
    array (
      't' =>
      array (
        0 => 'application/x-perl',
      ),
    ),
    'pod6' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'por' =>
    array (
      't' =>
      array (
        0 => 'application/x-spss-por',
      ),
    ),
    'portpkg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.macports.portpkg',
      ),
    ),
    'pot' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint',
        1 => 'text/x-gettext-translation-template',
      ),
    ),
    'potm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint.template.macroenabled.12',
      ),
    ),
    'potx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.presentationml.template',
      ),
    ),
    'ppam' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint.addin.macroenabled.12',
      ),
    ),
    'ppd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cups-ppd',
      ),
    ),
    'ppm' =>
    array (
      't' =>
      array (
        0 => 'image/x-portable-pixmap',
      ),
    ),
    'pps' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint',
      ),
    ),
    'ppsm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint.slideshow.macroenabled.12',
      ),
    ),
    'ppsx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
      ),
    ),
    'ppt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint',
      ),
    ),
    'pptm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint.presentation.macroenabled.12',
      ),
    ),
    'pptx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
      ),
    ),
    'ppz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint',
      ),
    ),
    'pqa' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.palm',
      ),
    ),
    'prc' =>
    array (
      't' =>
      array (
        0 => 'application/x-mobipocket-ebook',
        1 => 'application/vnd.palm',
      ),
    ),
    'pre' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-freelance',
      ),
    ),
    'prf' =>
    array (
      't' =>
      array (
        0 => 'application/pics-rules',
      ),
    ),
    'ps' =>
    array (
      't' =>
      array (
        0 => 'application/postscript',
      ),
    ),
    'ps.bz2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzpostscript',
      ),
    ),
    'ps.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-gzpostscript',
      ),
    ),
    'ps1' =>
    array (
      't' =>
      array (
        0 => 'application/x-powershell',
      ),
    ),
    'psafe3' =>
    array (
      't' =>
      array (
        0 => 'application/x-pwsafe3',
      ),
    ),
    'psafe4' =>
    array (
      't' =>
      array (
        0 => 'application/x-pwsafe4',
      ),
    ),
    'psb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.3gpp.pic-bw-small',
      ),
    ),
    'psd' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.adobe.photoshop',
      ),
    ),
    'psf' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-linux-psf',
        1 => 'audio/x-psf',
      ),
    ),
    'psf.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-gz-font-linux-psf',
      ),
    ),
    'psflib' =>
    array (
      't' =>
      array (
        0 => 'audio/x-psflib',
      ),
    ),
    'psid' =>
    array (
      't' =>
      array (
        0 => 'audio/prs.sid',
      ),
    ),
    'pskcxml' =>
    array (
      't' =>
      array (
        0 => 'application/pskc+xml',
      ),
    ),
    'psw' =>
    array (
      't' =>
      array (
        0 => 'application/x-pocket-word',
      ),
    ),
    'ptid' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.pvi.ptid1',
      ),
    ),
    'pub' =>
    array (
      't' =>
      array (
        0 => 'application/x-mspublisher',
        1 => 'application/vnd.ms-publisher',
        2 => 'text/x-ssh-public-key',
      ),
    ),
    'puml' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.plantuml',
      ),
    ),
    'pvb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.3gpp.pic-bw-var',
      ),
    ),
    'pvsconfig' =>
    array (
      't' =>
      array (
        0 => 'text/x-pvs-studio-config',
      ),
    ),
    'pw' =>
    array (
      't' =>
      array (
        0 => 'application/x-pw',
      ),
    ),
    'pwg' =>
    array (
      't' =>
      array (
        0 => 'image/pwg-raster',
      ),
    ),
    'pwn' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.3m.post-it-notes',
      ),
    ),
    'pxd' =>
    array (
      't' =>
      array (
        0 => 'text/x-cython',
      ),
    ),
    'pxi' =>
    array (
      't' =>
      array (
        0 => 'text/x-cython',
      ),
    ),
    'pxr' =>
    array (
      't' =>
      array (
        0 => 'image/x-pxr',
      ),
    ),
    'py' =>
    array (
      't' =>
      array (
        0 => 'text/x-python3',
        1 => 'text/x-python2',
        2 => 'text/x-python',
      ),
    ),
    'py2' =>
    array (
      't' =>
      array (
        0 => 'text/x-python2',
      ),
    ),
    'py3' =>
    array (
      't' =>
      array (
        0 => 'text/x-python3',
      ),
    ),
    'pya' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.ms-playready.media.pya',
      ),
    ),
    'pyc' =>
    array (
      't' =>
      array (
        0 => 'application/x-python-bytecode',
      ),
    ),
    'pyi' =>
    array (
      't' =>
      array (
        0 => 'text/x-python3',
      ),
    ),
    'pyo' =>
    array (
      't' =>
      array (
        0 => 'application/x-python-bytecode',
      ),
    ),
    'pys' =>
    array (
      't' =>
      array (
        0 => 'application/x-pyspread-bz-spreadsheet',
      ),
    ),
    'pysu' =>
    array (
      't' =>
      array (
        0 => 'application/x-pyspread-spreadsheet',
      ),
    ),
    'pyv' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.ms-playready.media.pyv',
      ),
    ),
    'pyx' =>
    array (
      't' =>
      array (
        0 => 'text/x-cython',
      ),
    ),
    'pzx' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-pzx',
      ),
    ),
    'qam' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.epson.quickanime',
      ),
    ),
    'qbo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.intu.qbo',
      ),
    ),
    'qbrew' =>
    array (
      't' =>
      array (
        0 => 'application/x-qbrew',
      ),
    ),
    'qcow' =>
    array (
      't' =>
      array (
        0 => 'application/x-qemu-disk',
      ),
    ),
    'qcow2' =>
    array (
      't' =>
      array (
        0 => 'application/x-qemu-disk',
      ),
    ),
    'qd' =>
    array (
      't' =>
      array (
        0 => 'application/x-raw-floppy-disk-image',
      ),
    ),
    'qed' =>
    array (
      't' =>
      array (
        0 => 'application/x-qed-disk',
      ),
    ),
    'qfx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.intu.qfx',
      ),
    ),
    'qif' =>
    array (
      't' =>
      array (
        0 => 'application/x-qw',
        1 => 'image/x-quicktime',
      ),
    ),
    'qml' =>
    array (
      't' =>
      array (
        0 => 'text/x-qml',
      ),
    ),
    'qmlproject' =>
    array (
      't' =>
      array (
        0 => 'text/x-qml',
      ),
    ),
    'qmltypes' =>
    array (
      't' =>
      array (
        0 => 'text/x-qml',
      ),
    ),
    'qoi' =>
    array (
      't' =>
      array (
        0 => 'image/qoi',
      ),
    ),
    'qp' =>
    array (
      't' =>
      array (
        0 => 'application/x-qpress',
      ),
    ),
    'qps' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.publishare-delta-tree',
      ),
    ),
    'qpw' =>
    array (
      't' =>
      array (
        0 => 'application/x-quattropro',
      ),
    ),
    'qs' =>
    array (
      't' =>
      array (
        0 => 'application/sparql-query',
      ),
    ),
    'qt' =>
    array (
      't' =>
      array (
        0 => 'video/quicktime',
      ),
    ),
    'qti' =>
    array (
      't' =>
      array (
        0 => 'application/x-qtiplot',
      ),
    ),
    'qti.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-qtiplot',
      ),
    ),
    'qtif' =>
    array (
      't' =>
      array (
        0 => 'image/x-quicktime',
      ),
    ),
    'qtl' =>
    array (
      't' =>
      array (
        0 => 'application/x-quicktime-media-link',
      ),
    ),
    'qtvr' =>
    array (
      't' =>
      array (
        0 => 'video/quicktime',
      ),
    ),
    'qwd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.quark.quarkxpress',
      ),
    ),
    'qwt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.quark.quarkxpress',
      ),
    ),
    'qxb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.quark.quarkxpress',
      ),
    ),
    'qxd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.quark.quarkxpress',
      ),
    ),
    'qxl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.quark.quarkxpress',
      ),
    ),
    'qxp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.quark.quarkxpress',
      ),
    ),
    'qxt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.quark.quarkxpress',
      ),
    ),
    'r' =>
    array (
      't' =>
      array (
        0 => 'text/x-r',
      ),
    ),
    'ra' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.rn-realaudio',
      ),
    ),
    'raf' =>
    array (
      't' =>
      array (
        0 => 'image/x-fuji-raf',
      ),
    ),
    'raku' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'rakudoc' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'rakumod' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'rakutest' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'ram' =>
    array (
      't' =>
      array (
        0 => 'application/ram',
      ),
    ),
    'raml' =>
    array (
      't' =>
      array (
        0 => 'application/raml+yaml',
      ),
    ),
    'rar' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rar',
      ),
    ),
    'ras' =>
    array (
      't' =>
      array (
        0 => 'image/x-cmu-raster',
      ),
    ),
    'raw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.img',
        1 => 'application/x-mbr-diskimage',
        2 => 'image/x-panasonic-rw',
        3 => 'application/x-kryoflux-stream',
      ),
    ),
    'raw-disk-image' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.img',
      ),
    ),
    'raw-disk-image.xz' =>
    array (
      't' =>
      array (
        0 => 'application/x-raw-disk-image-xz-compressed',
      ),
    ),
    'rax' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.rn-realaudio',
      ),
    ),
    'rb' =>
    array (
      't' =>
      array (
        0 => 'application/x-ruby',
      ),
    ),
    'rcprofile' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ipunplugged.rcprofile',
      ),
    ),
    'rdf' =>
    array (
      't' =>
      array (
        0 => 'application/rdf+xml',
      ),
    ),
    'rdfs' =>
    array (
      't' =>
      array (
        0 => 'application/rdf+xml',
      ),
    ),
    'rdz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.data-vision.rdz',
      ),
    ),
    'reg' =>
    array (
      't' =>
      array (
        0 => 'text/x-ms-regedit',
      ),
    ),
    'rej' =>
    array (
      't' =>
      array (
        0 => 'text/x-reject',
      ),
    ),
    'releases.xml' =>
    array (
      't' =>
      array (
        0 => 'application/x-freedesktop-appstream-releases',
      ),
    ),
    'rep' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.businessobjects',
      ),
    ),
    'res' =>
    array (
      't' =>
      array (
        0 => 'application/x-dtbresource+xml',
        1 => 'application/vnd.godot.resource.binary',
      ),
    ),
    'rfp.inary' =>
    array (
      't' =>
      array (
        0 => 'application/x-rfp-inary',
      ),
    ),
    'rgb' =>
    array (
      't' =>
      array (
        0 => 'image/x-rgb',
      ),
    ),
    'rgbe' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.radiance',
      ),
    ),
    'rif' =>
    array (
      't' =>
      array (
        0 => 'application/reginfo+xml',
      ),
    ),
    'rip' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.rip',
      ),
    ),
    'ris' =>
    array (
      't' =>
      array (
        0 => 'application/x-research-info-systems',
      ),
    ),
    'rl' =>
    array (
      't' =>
      array (
        0 => 'application/resource-lists+xml',
      ),
    ),
    'rlc' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.fujixerox.edmics-rlc',
      ),
    ),
    'rld' =>
    array (
      't' =>
      array (
        0 => 'application/resource-lists-diff+xml',
      ),
    ),
    'rle' =>
    array (
      't' =>
      array (
        0 => 'image/rle',
      ),
    ),
    'rm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rn-realmedia',
      ),
    ),
    'rmi' =>
    array (
      't' =>
      array (
        0 => 'audio/midi',
      ),
    ),
    'rmj' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rn-realmedia',
      ),
    ),
    'rmm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rn-realmedia',
      ),
    ),
    'rmp' =>
    array (
      't' =>
      array (
        0 => 'audio/x-pn-realaudio-plugin',
      ),
    ),
    'rms' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.jcp.javame.midlet-rms',
        1 => 'application/vnd.rn-realmedia',
      ),
    ),
    'rmvb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rn-realmedia',
      ),
    ),
    'rmx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rn-realmedia',
      ),
    ),
    'rnc' =>
    array (
      't' =>
      array (
        0 => 'application/relax-ng-compact-syntax',
      ),
    ),
    'rng' =>
    array (
      't' =>
      array (
        0 => 'application/xml',
      ),
    ),
    'roa' =>
    array (
      't' =>
      array (
        0 => 'application/rpki-roa',
      ),
    ),
    'roff' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
      ),
    ),
    'ros' =>
    array (
      't' =>
      array (
        0 => 'text/x-common-lisp',
      ),
    ),
    'rp' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.rn-realpix',
      ),
    ),
    'rp9' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.cloanto.rp9',
      ),
    ),
    'rpm' =>
    array (
      't' =>
      array (
        0 => 'application/x-rpm',
      ),
    ),
    'rpss' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nokia.radio-presets',
      ),
    ),
    'rpst' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nokia.radio-preset',
      ),
    ),
    'rq' =>
    array (
      't' =>
      array (
        0 => 'application/sparql-query',
      ),
    ),
    'rs' =>
    array (
      't' =>
      array (
        0 => 'application/rls-services+xml',
        1 => 'text/rust',
      ),
    ),
    'rsd' =>
    array (
      't' =>
      array (
        0 => 'application/rsd+xml',
      ),
    ),
    'rss' =>
    array (
      't' =>
      array (
        0 => 'application/rss+xml',
      ),
    ),
    'rst' =>
    array (
      't' =>
      array (
        0 => 'text/prs.fallenstein.rst',
      ),
    ),
    'rt' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.rn-realtext',
      ),
    ),
    'rtf' =>
    array (
      't' =>
      array (
        0 => 'application/rtf',
      ),
    ),
    'rtx' =>
    array (
      't' =>
      array (
        0 => 'text/richtext',
      ),
    ),
    'rv' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.rn-realvideo',
      ),
    ),
    'rvx' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.rn-realvideo',
      ),
    ),
    'rvz' =>
    array (
      't' =>
      array (
        0 => 'application/x-wii-rom',
        1 => 'application/x-gamecube-rom',
      ),
    ),
    'rw2' =>
    array (
      't' =>
      array (
        0 => 'image/x-panasonic-rw2',
      ),
    ),
    'rwl' =>
    array (
      't' =>
      array (
        0 => 'image/x-panasonic-rw2',
      ),
    ),
    'rz' =>
    array (
      't' =>
      array (
        0 => 'application/x-rzip',
      ),
    ),
    'rzx' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-rzx',
      ),
    ),
    's' =>
    array (
      't' =>
      array (
        0 => 'text/x-asm',
      ),
    ),
    's3m' =>
    array (
      't' =>
      array (
        0 => 'audio/s3m',
        1 => 'audio/x-s3m',
      ),
    ),
    's5x' =>
    array (
      't' =>
      array (
        0 => 'application/x-settlers-hok-map',
      ),
    ),
    's6map' =>
    array (
      't' =>
      array (
        0 => 'application/x-settlers-roae-map',
      ),
    ),
    's6xmap' =>
    array (
      't' =>
      array (
        0 => 'application/x-settlers-roae-map',
      ),
    ),
    'saf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yamaha.smaf-audio',
      ),
    ),
    'sage' =>
    array (
      't' =>
      array (
        0 => 'text/x-sagemath',
      ),
    ),
    'sam' =>
    array (
      't' =>
      array (
        0 => 'application/x-amipro',
      ),
    ),
    'sami' =>
    array (
      't' =>
      array (
        0 => 'application/x-sami',
      ),
    ),
    'sap' =>
    array (
      't' =>
      array (
        0 => 'application/x-thomson-sap-image',
      ),
    ),
    'sarif' =>
    array (
      't' =>
      array (
        0 => 'application/sarif+json',
      ),
    ),
    'sarif.json' =>
    array (
      't' =>
      array (
        0 => 'application/sarif+json',
      ),
    ),
    'sass' =>
    array (
      't' =>
      array (
        0 => 'text/x-sass',
      ),
    ),
    'sav' =>
    array (
      't' =>
      array (
        0 => 'application/x-spss-sav',
      ),
    ),
    'sbk' =>
    array (
      't' =>
      array (
        0 => 'audio/x-sf1',
      ),
    ),
    'sbml' =>
    array (
      't' =>
      array (
        0 => 'application/sbml+xml',
      ),
    ),
    'sc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ibm.secure-container',
        1 => 'text/x-scala',
      ),
    ),
    'sc8' =>
    array (
      't' =>
      array (
        0 => 'application/x-chip8-program',
      ),
    ),
    'scala' =>
    array (
      't' =>
      array (
        0 => 'text/x-scala',
      ),
    ),
    'scap' =>
    array (
      't' =>
      array (
        0 => 'application/x-pcapng',
      ),
    ),
    'scd' =>
    array (
      't' =>
      array (
        0 => 'application/x-msschedule',
      ),
    ),
    'scm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-screencam',
        1 => 'text/x-scheme',
      ),
    ),
    'scn' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.godot.scene.binary',
      ),
    ),
    'scope' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'scq' =>
    array (
      't' =>
      array (
        0 => 'application/scvp-cv-request',
      ),
    ),
    'scr' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
        1 => 'application/x-ms-ne-executable',
        2 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'scs' =>
    array (
      't' =>
      array (
        0 => 'application/scvp-cv-response',
      ),
    ),
    'scss' =>
    array (
      't' =>
      array (
        0 => 'text/x-scss',
      ),
    ),
    'sct' =>
    array (
      't' =>
      array (
        0 => 'text/scriptlet',
        1 => 'image/x-sct',
      ),
    ),
    'scurl' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.curl.scurl',
      ),
    ),
    'sda' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stardivision.draw',
        1 => 'application/x-stardraw',
      ),
    ),
    'sdc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stardivision.calc',
        1 => 'application/x-starcalc',
      ),
    ),
    'sdd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stardivision.impress',
        1 => 'application/x-starimpress',
      ),
    ),
    'sdkd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.solent.sdkm+xml',
      ),
    ),
    'sdkm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.solent.sdkm+xml',
      ),
    ),
    'sdm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stardivision.mail',
      ),
    ),
    'sdp' =>
    array (
      't' =>
      array (
        0 => 'application/sdp',
        1 => 'application/vnd.stardivision.impress-packed',
      ),
    ),
    'sds' =>
    array (
      't' =>
      array (
        0 => 'application/x-starchart',
        1 => 'application/vnd.stardivision.chart',
      ),
    ),
    'sdw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stardivision.writer',
        1 => 'application/x-starwriter',
      ),
    ),
    'sed' =>
    array (
      't' =>
      array (
        0 => 'text/x-sed',
      ),
    ),
    'see' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.seemail',
      ),
    ),
    'seed' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fdsn.seed',
      ),
    ),
    'sema' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sema',
      ),
    ),
    'semd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.semd',
      ),
    ),
    'semf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.semf',
      ),
    ),
    'ser' =>
    array (
      't' =>
      array (
        0 => 'application/java-serialized-object',
      ),
    ),
    'service' =>
    array (
      't' =>
      array (
        0 => 'text/x-dbus-service',
        1 => 'text/x-systemd-unit',
      ),
    ),
    'setpay' =>
    array (
      't' =>
      array (
        0 => 'application/set-payment-initiation',
      ),
    ),
    'setreg' =>
    array (
      't' =>
      array (
        0 => 'application/set-registration-initiation',
      ),
    ),
    'sf2' =>
    array (
      't' =>
      array (
        0 => 'audio/soundfont',
      ),
    ),
    'sf3' =>
    array (
      't' =>
      array (
        0 => 'audio/x-sf3',
        1 => 'application/x.sf3-archive',
        2 => 'audio/x.sf3',
        3 => 'image/x.sf3',
        4 => 'application/x.sf3-log',
        5 => 'model/x.sf3',
        6 => 'model/x.sf3-physics',
        7 => 'application/x.sf3-table',
        8 => 'application/x.sf3-text',
        9 => 'image/x.sf3-vector',
      ),
    ),
    'sfc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nintendo.snes.rom',
      ),
    ),
    'sfd-hdstx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.hydrostatix.sof-data',
      ),
    ),
    'sfs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.spotfire.sfs',
        1 => 'application/vnd.squashfs',
      ),
    ),
    'sfv' =>
    array (
      't' =>
      array (
        0 => 'text/x-sfv',
      ),
    ),
    'sg' =>
    array (
      't' =>
      array (
        0 => 'application/x-sg1000-rom',
      ),
    ),
    'sgb' =>
    array (
      't' =>
      array (
        0 => 'application/x-gameboy-rom',
      ),
    ),
    'sgd' =>
    array (
      't' =>
      array (
        0 => 'application/x-genesis-rom',
      ),
    ),
    'sgf' =>
    array (
      't' =>
      array (
        0 => 'application/x-go-sgf',
      ),
    ),
    'sgi' =>
    array (
      't' =>
      array (
        0 => 'image/sgi',
        1 => 'image/x-sgi',
      ),
    ),
    'sgl' =>
    array (
      't' =>
      array (
        0 => 'application/x-starwriter-global',
        1 => 'application/vnd.stardivision.writer-global',
      ),
    ),
    'sgm' =>
    array (
      't' =>
      array (
        0 => 'text/sgml',
      ),
    ),
    'sgml' =>
    array (
      't' =>
      array (
        0 => 'text/sgml',
      ),
    ),
    'sh' =>
    array (
      't' =>
      array (
        0 => 'application/x-sh',
        1 => 'text/x-shellscript',
      ),
    ),
    'shape' =>
    array (
      't' =>
      array (
        0 => 'application/x-dia-shape',
      ),
    ),
    'shar' =>
    array (
      't' =>
      array (
        0 => 'application/x-shar',
      ),
    ),
    'shf' =>
    array (
      't' =>
      array (
        0 => 'application/shf+xml',
      ),
    ),
    'shn' =>
    array (
      't' =>
      array (
        0 => 'application/x-shorten',
      ),
    ),
    'shp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shp',
      ),
    ),
    'shtml' =>
    array (
      't' =>
      array (
        0 => 'text/x-server-parsed-html',
      ),
    ),
    'shx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shx',
      ),
    ),
    'siag' =>
    array (
      't' =>
      array (
        0 => 'application/x-siag',
      ),
    ),
    'sid' =>
    array (
      't' =>
      array (
        0 => 'image/x-mrsid-image',
        1 => 'audio/prs.sid',
      ),
    ),
    'sieve' =>
    array (
      't' =>
      array (
        0 => 'application/sieve',
      ),
    ),
    'sig' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-signature',
      ),
    ),
    'sik' =>
    array (
      't' =>
      array (
        0 => 'application/x-trash',
      ),
    ),
    'sil' =>
    array (
      't' =>
      array (
        0 => 'audio/silk',
      ),
    ),
    'silo' =>
    array (
      't' =>
      array (
        0 => 'model/mesh',
      ),
    ),
    'sis' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.symbian.install',
      ),
    ),
    'sisx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.symbian.install',
        1 => 'x-epoc/x-sisx-app',
      ),
    ),
    'sit' =>
    array (
      't' =>
      array (
        0 => 'application/x-stuffit',
      ),
    ),
    'sitx' =>
    array (
      't' =>
      array (
        0 => 'application/x-stuffitx',
      ),
    ),
    'siv' =>
    array (
      't' =>
      array (
        0 => 'application/sieve',
      ),
    ),
    'sk' =>
    array (
      't' =>
      array (
        0 => 'image/x-skencil',
      ),
    ),
    'sk1' =>
    array (
      't' =>
      array (
        0 => 'image/x-skencil',
      ),
    ),
    'skd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.koan',
      ),
    ),
    'skm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.koan',
      ),
    ),
    'skp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.koan',
      ),
    ),
    'skr' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-keys',
      ),
    ),
    'skt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.koan',
      ),
    ),
    'sldm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint.slide.macroenabled.12',
      ),
    ),
    'sldx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.presentationml.slide',
      ),
    ),
    'slice' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'slint' =>
    array (
      't' =>
      array (
        0 => 'text/slint',
      ),
    ),
    'slk' =>
    array (
      't' =>
      array (
        0 => 'application/x-sylk',
      ),
    ),
    'slp' =>
    array (
      't' =>
      array (
        0 => 'application/x-slippi',
        1 => 'application/x-slp',
      ),
    ),
    'slt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.epson.salt',
        1 => 'application/x-spectrum-slt',
      ),
    ),
    'sm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stepmania.stepchart',
      ),
    ),
    'smaf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.smaf',
      ),
    ),
    'smc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nintendo.snes.rom',
      ),
    ),
    'smd' =>
    array (
      't' =>
      array (
        0 => 'application/x-starmail',
        1 => 'application/x-genesis-rom-smd',
      ),
    ),
    'smf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stardivision.math',
        1 => 'application/x-starmath',
      ),
    ),
    'smi' =>
    array (
      't' =>
      array (
        0 => 'application/smil+xml',
        1 => 'application/x-sami',
      ),
    ),
    'smil' =>
    array (
      't' =>
      array (
        0 => 'application/smil+xml',
      ),
    ),
    'smk' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.radgamettools.smacker',
      ),
    ),
    'sml' =>
    array (
      't' =>
      array (
        0 => 'application/smil+xml',
      ),
    ),
    'sms' =>
    array (
      't' =>
      array (
        0 => 'application/x-sms-rom',
      ),
    ),
    'smv' =>
    array (
      't' =>
      array (
        0 => 'video/x-smv',
      ),
    ),
    'smzip' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stepmania.package',
      ),
    ),
    'sna' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-sna',
      ),
    ),
    'snap' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.snap',
      ),
    ),
    'snbt' =>
    array (
      't' =>
      array (
        0 => 'text/snbt',
      ),
    ),
    'snd' =>
    array (
      't' =>
      array (
        0 => 'audio/basic',
      ),
    ),
    'snf' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-snf',
      ),
    ),
    'so' =>
    array (
      't' =>
      array (
        0 => 'application/octet-stream',
        1 => 'application/x-sharedlib',
      ),
    ),
    'socket' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'sos' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.sosi',
      ),
    ),
    'spc' =>
    array (
      't' =>
      array (
        0 => 'application/x-pkcs7-certificates',
      ),
    ),
    'spd' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-speedo',
      ),
    ),
    'spdx' =>
    array (
      't' =>
      array (
        0 => 'text/spdx',
      ),
    ),
    'spdx.json' =>
    array (
      't' =>
      array (
        0 => 'application/spdx+json',
      ),
    ),
    'spec' =>
    array (
      't' =>
      array (
        0 => 'text/x-rpm-spec',
      ),
    ),
    'spf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.yamaha.smaf-phrase',
      ),
    ),
    'spl' =>
    array (
      't' =>
      array (
        0 => 'application/x-futuresplash',
        1 => 'application/vnd.adobe.flash.movie',
      ),
    ),
    'spm' =>
    array (
      't' =>
      array (
        0 => 'application/x-source-rpm',
      ),
    ),
    'spot' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.in3d.spot',
      ),
    ),
    'spp' =>
    array (
      't' =>
      array (
        0 => 'application/scvp-vp-response',
      ),
    ),
    'spq' =>
    array (
      't' =>
      array (
        0 => 'application/scvp-vp-request',
      ),
    ),
    'spx' =>
    array (
      't' =>
      array (
        0 => 'audio/ogg',
        1 => 'application/x-apple-systemprofiler+xml',
        2 => 'audio/x-speex+ogg',
        3 => 'audio/x-speex',
      ),
    ),
    'sqfs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.squashfs',
      ),
    ),
    'sql' =>
    array (
      't' =>
      array (
        0 => 'application/x-sql',
        1 => 'application/sql',
      ),
    ),
    'sqlite' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sqlite3',
        1 => 'application/x-sqlite2',
        2 => 'application/geopackage+sqlite3',
        3 => 'application/x-mbtiles',
        4 => 'application/x-esri-spatially-enabled-db',
      ),
    ),
    'sqlite2' =>
    array (
      't' =>
      array (
        0 => 'application/x-sqlite2',
      ),
    ),
    'sqlite3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sqlite3',
        1 => 'application/x-esri-spatially-enabled-db',
      ),
    ),
    'sqsh' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.squashfs',
      ),
    ),
    'squashfs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.squashfs',
      ),
    ),
    'sr2' =>
    array (
      't' =>
      array (
        0 => 'image/x-sony-sr2',
      ),
    ),
    'src' =>
    array (
      't' =>
      array (
        0 => 'application/x-wais-source',
      ),
    ),
    'src.rpm' =>
    array (
      't' =>
      array (
        0 => 'application/x-source-rpm',
      ),
    ),
    'srf' =>
    array (
      't' =>
      array (
        0 => 'image/x-sony-srf',
      ),
    ),
    'srt' =>
    array (
      't' =>
      array (
        0 => 'application/x-subrip',
      ),
    ),
    'sru' =>
    array (
      't' =>
      array (
        0 => 'application/sru+xml',
      ),
    ),
    'srw' =>
    array (
      't' =>
      array (
        0 => 'image/x-samsung-srw',
      ),
    ),
    'srx' =>
    array (
      't' =>
      array (
        0 => 'application/sparql-results+xml',
      ),
    ),
    'ss' =>
    array (
      't' =>
      array (
        0 => 'text/x-scheme',
      ),
    ),
    'ssa' =>
    array (
      't' =>
      array (
        0 => 'text/x-ssa',
      ),
    ),
    'ssdl' =>
    array (
      't' =>
      array (
        0 => 'application/ssdl+xml',
      ),
    ),
    'sse' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.kodak-descriptor',
      ),
    ),
    'ssf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.epson.ssf',
      ),
    ),
    'ssml' =>
    array (
      't' =>
      array (
        0 => 'application/ssml+xml',
      ),
    ),
    'st' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sailingtracker.track',
      ),
    ),
    'stc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.calc.template',
      ),
    ),
    'std' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.draw.template',
      ),
    ),
    'step' =>
    array (
      't' =>
      array (
        0 => 'model/step',
      ),
    ),
    'stf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wt.stf',
      ),
    ),
    'sti' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.impress.template',
        1 => 'image/x-sinar-sti',
      ),
    ),
    'stk' =>
    array (
      't' =>
      array (
        0 => 'application/hyperstudio',
        1 => 'audio/x-mod',
      ),
    ),
    'stl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-pki.stl',
        1 => 'model/stl',
      ),
    ),
    'stm' =>
    array (
      't' =>
      array (
        0 => 'audio/x-stm',
      ),
    ),
    'stp' =>
    array (
      't' =>
      array (
        0 => 'model/step',
      ),
    ),
    'stpz' =>
    array (
      't' =>
      array (
        0 => 'model/step+zip',
      ),
    ),
    'str' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.pg.format',
      ),
    ),
    'stw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.writer.template',
      ),
    ),
    'sty' =>
    array (
      't' =>
      array (
        0 => 'text/x-tex',
      ),
    ),
    'sub' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.dvb.subtitle',
        1 => 'image/vnd.dvb.subtitle',
        2 => 'text/x-microdvd',
        3 => 'text/x-mpsub',
        4 => 'text/x-subviewer',
        5 => 'text/x-flipper-subghz',
      ),
    ),
    'sublime-build' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-color-scheme' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-commands' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-completions' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-file-icons' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-keymap' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-macro' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-menu' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-mousemap' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-package' =>
    array (
      't' =>
      array (
        0 => 'application/x-sublime-package',
      ),
    ),
    'sublime-project' =>
    array (
      't' =>
      array (
        0 => 'application/x-sublime-project',
      ),
    ),
    'sublime-settings' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-snippet' =>
    array (
      't' =>
      array (
        0 => 'application/xml',
      ),
    ),
    'sublime-syntax' =>
    array (
      't' =>
      array (
        0 => 'application/yaml',
      ),
    ),
    'sublime-theme' =>
    array (
      't' =>
      array (
        0 => 'application/json5',
      ),
    ),
    'sublime-workspace' =>
    array (
      't' =>
      array (
        0 => 'application/x-sublime-workspace',
      ),
    ),
    'sun' =>
    array (
      't' =>
      array (
        0 => 'image/x-sun-raster',
      ),
    ),
    'sus' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sus-calendar',
      ),
    ),
    'susp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sus-calendar',
      ),
    ),
    'sv' =>
    array (
      't' =>
      array (
        0 => 'text/x-svsrc',
      ),
    ),
    'sv4cpio' =>
    array (
      't' =>
      array (
        0 => 'application/x-sv4cpio',
      ),
    ),
    'sv4crc' =>
    array (
      't' =>
      array (
        0 => 'application/x-sv4crc',
      ),
    ),
    'svc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dvb.service',
      ),
    ),
    'svd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.svd',
      ),
    ),
    'svg' =>
    array (
      't' =>
      array (
        0 => 'image/svg+xml',
      ),
    ),
    'svg.gz' =>
    array (
      't' =>
      array (
        0 => 'image/svg+xml-compressed',
      ),
    ),
    'svgz' =>
    array (
      't' =>
      array (
        0 => 'image/svg+xml',
        1 => 'image/svg+xml-compressed',
      ),
    ),
    'svh' =>
    array (
      't' =>
      array (
        0 => 'text/x-svhdr',
      ),
    ),
    'swa' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'swap' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'swf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.flash.movie',
      ),
    ),
    'swi' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.aristanetworks.swi',
      ),
    ),
    'swift' =>
    array (
      't' =>
      array (
        0 => 'text/x-swift',
      ),
    ),
    'swm' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-wim',
      ),
    ),
    'sxc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.calc',
      ),
    ),
    'sxd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.draw',
      ),
    ),
    'sxg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.writer.global',
      ),
    ),
    'sxi' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.impress',
      ),
    ),
    'sxm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.math',
      ),
    ),
    'sxw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sun.xml.writer',
      ),
    ),
    'sylk' =>
    array (
      't' =>
      array (
        0 => 'application/x-sylk',
      ),
    ),
    'sys' =>
    array (
      't' =>
      array (
        0 => 'application/x-lx-executable',
        1 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'szx' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-szx',
      ),
    ),
    't' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
        1 => 'application/x-perl',
      ),
    ),
    't2t' =>
    array (
      't' =>
      array (
        0 => 'text/x-txt2tags',
      ),
    ),
    't3' =>
    array (
      't' =>
      array (
        0 => 'application/x-t3vm-image',
      ),
    ),
    't64' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-tape',
      ),
    ),
    'tab.sf3' =>
    array (
      't' =>
      array (
        0 => 'application/x.sf3-table',
      ),
    ),
    'taglet' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mynfc',
      ),
    ),
    'tak' =>
    array (
      't' =>
      array (
        0 => 'audio/x-tak',
      ),
    ),
    'tao' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.tao.intent-module-archive',
      ),
    ),
    'tap' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-tape',
        1 => 'application/x-spectrum-tap',
      ),
    ),
    'tar' =>
    array (
      't' =>
      array (
        0 => 'application/x-tar',
      ),
    ),
    'tar.br' =>
    array (
      't' =>
      array (
        0 => 'application/x-brotli-compressed-tar',
      ),
    ),
    'tar.bz' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip1-compressed-tar',
      ),
    ),
    'tar.bz2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2-compressed-tar',
      ),
    ),
    'tar.bz3' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip3-compressed-tar',
      ),
    ),
    'tar.gz' =>
    array (
      't' =>
      array (
        0 => 'application/x-compressed-tar',
      ),
    ),
    'tar.lrz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lrzip-compressed-tar',
      ),
    ),
    'tar.lz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lzip-compressed-tar',
      ),
    ),
    'tar.lz4' =>
    array (
      't' =>
      array (
        0 => 'application/x-lz4-compressed-tar',
      ),
    ),
    'tar.lzma' =>
    array (
      't' =>
      array (
        0 => 'application/x-lzma-compressed-tar',
      ),
    ),
    'tar.lzo' =>
    array (
      't' =>
      array (
        0 => 'application/x-tzo',
      ),
    ),
    'tar.rz' =>
    array (
      't' =>
      array (
        0 => 'application/x-rzip-compressed-tar',
      ),
    ),
    'tar.xz' =>
    array (
      't' =>
      array (
        0 => 'application/x-xz-compressed-tar',
      ),
    ),
    'tar.z' =>
    array (
      't' =>
      array (
        0 => 'application/x-tarz',
      ),
    ),
    'tar.zst' =>
    array (
      't' =>
      array (
        0 => 'application/x-zstd-compressed-tar',
      ),
    ),
    'target' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'taz' =>
    array (
      't' =>
      array (
        0 => 'application/x-tarz',
      ),
    ),
    'tb2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2-compressed-tar',
      ),
    ),
    'tbr' =>
    array (
      't' =>
      array (
        0 => 'application/x-brotli-compressed-tar',
      ),
    ),
    'tbz' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip1-compressed-tar',
      ),
    ),
    'tbz2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2-compressed-tar',
      ),
    ),
    'tbz3' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip3-compressed-tar',
      ),
    ),
    'tcap' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.3gpp2.tcap',
      ),
    ),
    'tcl' =>
    array (
      't' =>
      array (
        0 => 'application/x-tcl',
        1 => 'text/tcl',
      ),
    ),
    'td' =>
    array (
      't' =>
      array (
        0 => 'application/x-toutdoux',
        1 => 'text/x-tablegen',
      ),
    ),
    'teacher' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.smart.teacher',
      ),
    ),
    'tei' =>
    array (
      't' =>
      array (
        0 => 'application/tei+xml',
      ),
    ),
    'teicorpus' =>
    array (
      't' =>
      array (
        0 => 'application/tei+xml',
      ),
    ),
    'tex' =>
    array (
      't' =>
      array (
        0 => 'text/x-tex',
      ),
    ),
    'texi' =>
    array (
      't' =>
      array (
        0 => 'application/x-texinfo',
        1 => 'application/texinfo',
      ),
    ),
    'texinfo' =>
    array (
      't' =>
      array (
        0 => 'application/x-texinfo',
        1 => 'application/texinfo',
      ),
    ),
    'text' =>
    array (
      't' =>
      array (
        0 => 'text/plain',
      ),
    ),
    'textpb' =>
    array (
      't' =>
      array (
        0 => 'text/x-protobuf-text',
      ),
    ),
    'textproto' =>
    array (
      't' =>
      array (
        0 => 'text/x-protobuf-text',
      ),
    ),
    'tfi' =>
    array (
      't' =>
      array (
        0 => 'application/thraud+xml',
      ),
    ),
    'tfm' =>
    array (
      't' =>
      array (
        0 => 'application/x-tex-tfm',
      ),
    ),
    'tga' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'tgz' =>
    array (
      't' =>
      array (
        0 => 'application/x-compressed-tar',
      ),
    ),
    'theme' =>
    array (
      't' =>
      array (
        0 => 'application/x-theme',
      ),
    ),
    'themepack' =>
    array (
      't' =>
      array (
        0 => 'application/x-windows-themepack',
      ),
    ),
    'thmx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-officetheme',
      ),
    ),
    'tic' =>
    array (
      't' =>
      array (
        0 => 'application/x-tic80-item',
      ),
    ),
    'tif' =>
    array (
      't' =>
      array (
        0 => 'image/tiff',
      ),
    ),
    'tiff' =>
    array (
      't' =>
      array (
        0 => 'image/tiff',
      ),
    ),
    'tim' =>
    array (
      't' =>
      array (
        0 => 'image/x-tim',
      ),
    ),
    'timer' =>
    array (
      't' =>
      array (
        0 => 'text/x-systemd-unit',
      ),
    ),
    'tk' =>
    array (
      't' =>
      array (
        0 => 'text/tcl',
      ),
    ),
    'tlrz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lrzip-compressed-tar',
      ),
    ),
    'tlz' =>
    array (
      't' =>
      array (
        0 => 'application/x-lzma-compressed-tar',
      ),
    ),
    'tmo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.tmobile-livetv',
      ),
    ),
    'tmx' =>
    array (
      't' =>
      array (
        0 => 'application/x-tiled-tmx',
      ),
    ),
    'tnef' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-tnef',
      ),
    ),
    'tnf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-tnef',
      ),
    ),
    'toc' =>
    array (
      't' =>
      array (
        0 => 'application/x-cdrdao-toc',
      ),
    ),
    'toml' =>
    array (
      't' =>
      array (
        0 => 'application/toml',
      ),
    ),
    'torrent' =>
    array (
      't' =>
      array (
        0 => 'application/x-bittorrent',
      ),
    ),
    'tpic' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'tpl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.groove-tool-template',
      ),
    ),
    'tpt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.trid.tpt',
      ),
    ),
    'tr' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
      ),
    ),
    'tra' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.trueapp',
      ),
    ),
    'tres' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.godot.resource.text',
      ),
    ),
    'trig' =>
    array (
      't' =>
      array (
        0 => 'application/trig',
      ),
    ),
    'trm' =>
    array (
      't' =>
      array (
        0 => 'application/x-msterminal',
      ),
    ),
    'trz' =>
    array (
      't' =>
      array (
        0 => 'application/x-rzip-compressed-tar',
      ),
    ),
    'ts' =>
    array (
      't' =>
      array (
        0 => 'video/mp2t',
        1 => 'application/typescript',
        2 => 'text/vnd.trolltech.linguist',
      ),
    ),
    'tscn' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.godot.scene.text',
      ),
    ),
    'tsd' =>
    array (
      't' =>
      array (
        0 => 'application/timestamped-data',
      ),
    ),
    'tsv' =>
    array (
      't' =>
      array (
        0 => 'text/tab-separated-values',
      ),
    ),
    'tsx' =>
    array (
      't' =>
      array (
        0 => 'text/tsx',
        1 => 'application/x-tiled-tsx',
      ),
    ),
    'tta' =>
    array (
      't' =>
      array (
        0 => 'audio/x-tta',
      ),
    ),
    'ttc' =>
    array (
      't' =>
      array (
        0 => 'font/collection',
      ),
    ),
    'ttf' =>
    array (
      't' =>
      array (
        0 => 'font/ttf',
      ),
    ),
    'ttl' =>
    array (
      't' =>
      array (
        0 => 'text/turtle',
      ),
    ),
    'ttx' =>
    array (
      't' =>
      array (
        0 => 'application/x-font-ttx',
      ),
    ),
    'twd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.simtech-mindmapper',
      ),
    ),
    'twds' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.simtech-mindmapper',
      ),
    ),
    'twig' =>
    array (
      't' =>
      array (
        0 => 'text/x-twig',
      ),
    ),
    'txd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.genomatix.tuxedo',
      ),
    ),
    'txf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mobius.txf',
      ),
    ),
    'txt' =>
    array (
      't' =>
      array (
        0 => 'text/plain',
      ),
    ),
    'txt.sf3' =>
    array (
      't' =>
      array (
        0 => 'application/x.sf3-text',
      ),
    ),
    'txtpb' =>
    array (
      't' =>
      array (
        0 => 'text/x-protobuf-text',
      ),
    ),
    'txz' =>
    array (
      't' =>
      array (
        0 => 'application/x-xz-compressed-tar',
      ),
    ),
    'typ' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.typst',
      ),
    ),
    'tzo' =>
    array (
      't' =>
      array (
        0 => 'application/x-tzo',
      ),
    ),
    'tzst' =>
    array (
      't' =>
      array (
        0 => 'application/x-zstd-compressed-tar',
      ),
    ),
    'tzx' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-tzx',
      ),
    ),
    'u32' =>
    array (
      't' =>
      array (
        0 => 'application/x-authorware-bin',
      ),
    ),
    'ubj' =>
    array (
      't' =>
      array (
        0 => 'application/ubjson',
      ),
    ),
    'udeb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.debian.binary-package',
      ),
    ),
    'ufd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ufdl',
      ),
    ),
    'ufdl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ufdl',
      ),
    ),
    'ufraw' =>
    array (
      't' =>
      array (
        0 => 'application/x-ufraw',
      ),
    ),
    'ui' =>
    array (
      't' =>
      array (
        0 => 'application/x-designer',
        1 => 'application/x-gtk-builder',
      ),
    ),
    'uil' =>
    array (
      't' =>
      array (
        0 => 'text/x-uil',
      ),
    ),
    'ult' =>
    array (
      't' =>
      array (
        0 => 'audio/x-ult',
      ),
    ),
    'ulx' =>
    array (
      't' =>
      array (
        0 => 'application/x-glulx',
      ),
    ),
    'umj' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.umajin',
      ),
    ),
    'unf' =>
    array (
      't' =>
      array (
        0 => 'application/x-nes-rom',
      ),
    ),
    'uni' =>
    array (
      't' =>
      array (
        0 => 'audio/x-669',
      ),
    ),
    'unif' =>
    array (
      't' =>
      array (
        0 => 'application/x-nes-rom',
      ),
    ),
    'unityweb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.unity',
      ),
    ),
    'uoml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.uoml+xml',
      ),
    ),
    'uri' =>
    array (
      't' =>
      array (
        0 => 'text/uri-list',
      ),
    ),
    'uris' =>
    array (
      't' =>
      array (
        0 => 'text/uri-list',
      ),
    ),
    'url' =>
    array (
      't' =>
      array (
        0 => 'application/x-mswinurl',
      ),
    ),
    'urls' =>
    array (
      't' =>
      array (
        0 => 'text/uri-list',
      ),
    ),
    'usd' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.usda',
        1 => 'model/x-usdc',
      ),
    ),
    'usda' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.usda',
      ),
    ),
    'usdc' =>
    array (
      't' =>
      array (
        0 => 'model/x-usdc',
      ),
    ),
    'usdz' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.usdz+zip',
      ),
    ),
    'ustar' =>
    array (
      't' =>
      array (
        0 => 'application/x-ustar',
      ),
    ),
    'utz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.uiq.theme',
      ),
    ),
    'uu' =>
    array (
      't' =>
      array (
        0 => 'text/x-uuencode',
      ),
    ),
    'uue' =>
    array (
      't' =>
      array (
        0 => 'text/x-uuencode',
      ),
    ),
    'uva' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.dece.audio',
      ),
    ),
    'uvd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.data',
      ),
    ),
    'uvf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.data',
      ),
    ),
    'uvg' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.dece.graphic',
      ),
    ),
    'uvh' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.hd',
      ),
    ),
    'uvi' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.dece.graphic',
      ),
    ),
    'uvm' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.mobile',
      ),
    ),
    'uvp' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.pd',
      ),
    ),
    'uvs' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.sd',
      ),
    ),
    'uvt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.ttml+xml',
      ),
    ),
    'uvu' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.uvvu.mp4',
      ),
    ),
    'uvv' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.video',
      ),
    ),
    'uvva' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.dece.audio',
      ),
    ),
    'uvvd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.data',
      ),
    ),
    'uvvf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.data',
      ),
    ),
    'uvvg' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.dece.graphic',
      ),
    ),
    'uvvh' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.hd',
      ),
    ),
    'uvvi' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.dece.graphic',
      ),
    ),
    'uvvm' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.mobile',
      ),
    ),
    'uvvp' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.pd',
      ),
    ),
    'uvvs' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.sd',
      ),
    ),
    'uvvt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.ttml+xml',
      ),
    ),
    'uvvu' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.uvvu.mp4',
      ),
    ),
    'uvvv' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.dece.video',
      ),
    ),
    'uvvx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.unspecified',
      ),
    ),
    'uvvz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.zip',
      ),
    ),
    'uvx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.unspecified',
      ),
    ),
    'uvz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dece.zip',
      ),
    ),
    'v' =>
    array (
      't' =>
      array (
        0 => 'text/x-verilog',
      ),
    ),
    'v64' =>
    array (
      't' =>
      array (
        0 => 'application/x-n64-rom',
      ),
    ),
    'vala' =>
    array (
      't' =>
      array (
        0 => 'text/x-vala',
      ),
    ),
    'vapi' =>
    array (
      't' =>
      array (
        0 => 'text/x-vala',
      ),
    ),
    'vb' =>
    array (
      't' =>
      array (
        0 => 'application/x-virtual-boy-rom',
        1 => 'text/x-vb',
      ),
    ),
    'vbe' =>
    array (
      't' =>
      array (
        0 => 'text/vbscript.encode',
      ),
    ),
    'vbs' =>
    array (
      't' =>
      array (
        0 => 'text/vbscript',
      ),
    ),
    'vcard' =>
    array (
      't' =>
      array (
        0 => 'text/vcard',
      ),
    ),
    'vcd' =>
    array (
      't' =>
      array (
        0 => 'application/x-cdlink',
      ),
    ),
    'vcf' =>
    array (
      't' =>
      array (
        0 => 'text/vcard',
      ),
    ),
    'vcg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.groove-vcard',
      ),
    ),
    'vcs' =>
    array (
      't' =>
      array (
        0 => 'text/calendar',
      ),
    ),
    'vct' =>
    array (
      't' =>
      array (
        0 => 'text/vcard',
      ),
    ),
    'vcx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.vcx',
      ),
    ),
    'vda' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'vdi' =>
    array (
      't' =>
      array (
        0 => 'application/x-vdi-disk',
      ),
    ),
    'vec.sf3' =>
    array (
      't' =>
      array (
        0 => 'image/x.sf3-vector',
      ),
    ),
    'vhd' =>
    array (
      't' =>
      array (
        0 => 'text/x-vhdl',
        1 => 'application/x-vhd-disk',
      ),
    ),
    'vhdl' =>
    array (
      't' =>
      array (
        0 => 'text/x-vhdl',
      ),
    ),
    'vhdx' =>
    array (
      't' =>
      array (
        0 => 'application/x-vhdx-disk',
      ),
    ),
    'vis' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.visionary',
      ),
    ),
    'viv' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.vivo',
      ),
    ),
    'vivo' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.vivo',
      ),
    ),
    'vlc' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mpegurl',
      ),
    ),
    'vmdk' =>
    array (
      't' =>
      array (
        0 => 'application/x-vmdk-disk',
      ),
    ),
    'vob' =>
    array (
      't' =>
      array (
        0 => 'video/x-ms-vob',
        1 => 'video/mpeg',
      ),
    ),
    'voc' =>
    array (
      't' =>
      array (
        0 => 'audio/x-voc',
      ),
    ),
    'vor' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.stardivision.writer',
        1 => 'application/x-starwriter',
      ),
    ),
    'vox' =>
    array (
      't' =>
      array (
        0 => 'application/x-authorware-bin',
      ),
    ),
    'vpc' =>
    array (
      't' =>
      array (
        0 => 'application/x-vhd-disk',
      ),
    ),
    'vrm' =>
    array (
      't' =>
      array (
        0 => 'model/vrml',
      ),
    ),
    'vrml' =>
    array (
      't' =>
      array (
        0 => 'model/vrml',
      ),
    ),
    'vrt' =>
    array (
      't' =>
      array (
        0 => 'application/x-gdal-vrt+xml',
        1 => 'application/x-ogr-vrt+xml',
      ),
    ),
    'vsd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.visio',
      ),
    ),
    'vsdm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-visio.drawing.macroenabled.main+xml',
      ),
    ),
    'vsdx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-visio.drawing.main+xml',
      ),
    ),
    'vsf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.vsf',
      ),
    ),
    'vss' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.visio',
      ),
    ),
    'vssm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-visio.stencil.macroenabled.main+xml',
      ),
    ),
    'vssx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-visio.stencil.main+xml',
      ),
    ),
    'vst' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.visio',
        1 => 'image/x-tga',
      ),
    ),
    'vstm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-visio.template.macroenabled.main+xml',
      ),
    ),
    'vstx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-visio.template.main+xml',
      ),
    ),
    'vsw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.visio',
      ),
    ),
    'vtt' =>
    array (
      't' =>
      array (
        0 => 'text/vtt',
      ),
    ),
    'vtu' =>
    array (
      't' =>
      array (
        0 => 'model/vnd.vtu',
      ),
    ),
    'vxd' =>
    array (
      't' =>
      array (
        0 => 'application/x-lx-executable',
      ),
    ),
    'vxml' =>
    array (
      't' =>
      array (
        0 => 'application/voicexml+xml',
      ),
    ),
    'w3d' =>
    array (
      't' =>
      array (
        0 => 'application/x-director',
      ),
    ),
    'wad' =>
    array (
      't' =>
      array (
        0 => 'application/x-doom',
        1 => 'application/x-wii-wad',
        2 => 'application/x-doom-wad',
      ),
    ),
    'wasm' =>
    array (
      't' =>
      array (
        0 => 'application/wasm',
      ),
    ),
    'wav' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.wave',
      ),
    ),
    'wax' =>
    array (
      't' =>
      array (
        0 => 'audio/x-ms-wax',
      ),
    ),
    'wb1' =>
    array (
      't' =>
      array (
        0 => 'application/x-quattropro',
      ),
    ),
    'wb2' =>
    array (
      't' =>
      array (
        0 => 'application/x-quattropro',
      ),
    ),
    'wb3' =>
    array (
      't' =>
      array (
        0 => 'application/x-quattropro',
      ),
    ),
    'wbmp' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.wap.wbmp',
      ),
    ),
    'wbs' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.criticaltools.wbs+xml',
      ),
    ),
    'wbxml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wap.wbxml',
      ),
    ),
    'wcm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-works',
      ),
    ),
    'wdb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-works',
      ),
    ),
    'wdp' =>
    array (
      't' =>
      array (
        0 => 'image/jxr',
      ),
    ),
    'weba' =>
    array (
      't' =>
      array (
        0 => 'audio/webm',
      ),
    ),
    'webm' =>
    array (
      't' =>
      array (
        0 => 'video/webm',
      ),
    ),
    'webmanifest' =>
    array (
      't' =>
      array (
        0 => 'application/manifest+json',
      ),
    ),
    'webp' =>
    array (
      't' =>
      array (
        0 => 'image/webp',
      ),
    ),
    'wg' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.pmi.widget',
      ),
    ),
    'wgt' =>
    array (
      't' =>
      array (
        0 => 'application/widget',
      ),
    ),
    'wia' =>
    array (
      't' =>
      array (
        0 => 'application/x-wii-rom',
        1 => 'application/x-gamecube-rom',
      ),
    ),
    'wim' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-wim',
      ),
    ),
    'wk1' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'wk3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'wk4' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'wkdownload' =>
    array (
      't' =>
      array (
        0 => 'application/x-partial-download',
      ),
    ),
    'wks' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-works',
        1 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'wm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-asf',
      ),
    ),
    'wma' =>
    array (
      't' =>
      array (
        0 => 'audio/x-ms-wma',
      ),
    ),
    'wmd' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-wmd',
      ),
    ),
    'wmf' =>
    array (
      't' =>
      array (
        0 => 'image/wmf',
      ),
    ),
    'wml' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.wap.wml',
      ),
    ),
    'wmlc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wap.wmlc',
      ),
    ),
    'wmls' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.wap.wmlscript',
      ),
    ),
    'wmlsc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wap.wmlscriptc',
      ),
    ),
    'wmv' =>
    array (
      't' =>
      array (
        0 => 'video/x-ms-wmv',
      ),
    ),
    'wmx' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-asx',
      ),
    ),
    'wmz' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-wmz',
      ),
    ),
    'woff' =>
    array (
      't' =>
      array (
        0 => 'font/woff',
      ),
    ),
    'woff2' =>
    array (
      't' =>
      array (
        0 => 'font/woff2',
      ),
    ),
    'wp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'wp4' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'wp5' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'wp6' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'wpd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'wpg' =>
    array (
      't' =>
      array (
        0 => 'application/x-wpg',
      ),
    ),
    'wpl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-wpl',
      ),
    ),
    'wpp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'wps' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-works',
      ),
    ),
    'wqd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wqd',
      ),
    ),
    'wri' =>
    array (
      't' =>
      array (
        0 => 'application/x-mswrite',
      ),
    ),
    'wrl' =>
    array (
      't' =>
      array (
        0 => 'model/vrml',
      ),
    ),
    'ws' =>
    array (
      't' =>
      array (
        0 => 'application/x-wonderswan-rom',
      ),
    ),
    'wsc' =>
    array (
      't' =>
      array (
        0 => 'text/scriptlet',
        1 => 'application/x-wonderswan-color-rom',
      ),
    ),
    'wsdl' =>
    array (
      't' =>
      array (
        0 => 'application/wsdl+xml',
      ),
    ),
    'wsgi' =>
    array (
      't' =>
      array (
        0 => 'text/x-python',
      ),
    ),
    'wspolicy' =>
    array (
      't' =>
      array (
        0 => 'application/wspolicy+xml',
      ),
    ),
    'wtb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.webturbo',
      ),
    ),
    'wv' =>
    array (
      't' =>
      array (
        0 => 'audio/x-wavpack',
      ),
    ),
    'wvc' =>
    array (
      't' =>
      array (
        0 => 'audio/x-wavpack-correction',
      ),
    ),
    'wvp' =>
    array (
      't' =>
      array (
        0 => 'audio/x-wavpack',
      ),
    ),
    'wvx' =>
    array (
      't' =>
      array (
        0 => 'video/x-ms-wvx',
      ),
    ),
    'wwf' =>
    array (
      't' =>
      array (
        0 => 'application/x-wwf',
      ),
    ),
    'x32' =>
    array (
      't' =>
      array (
        0 => 'application/x-authorware-bin',
      ),
    ),
    'x3d' =>
    array (
      't' =>
      array (
        0 => 'model/x3d+xml',
      ),
    ),
    'x3db' =>
    array (
      't' =>
      array (
        0 => 'model/x3d+binary',
      ),
    ),
    'x3dbz' =>
    array (
      't' =>
      array (
        0 => 'model/x3d+binary',
      ),
    ),
    'x3dv' =>
    array (
      't' =>
      array (
        0 => 'model/x3d+vrml',
      ),
    ),
    'x3dvz' =>
    array (
      't' =>
      array (
        0 => 'model/x3d+vrml',
      ),
    ),
    'x3dz' =>
    array (
      't' =>
      array (
        0 => 'model/x3d+xml',
      ),
    ),
    'x3f' =>
    array (
      't' =>
      array (
        0 => 'image/x-sigma-x3f',
      ),
    ),
    'x64' =>
    array (
      't' =>
      array (
        0 => 'application/x-commodore-x64-disk',
      ),
    ),
    'xac' =>
    array (
      't' =>
      array (
        0 => 'application/x-gnucash',
      ),
    ),
    'xaml' =>
    array (
      't' =>
      array (
        0 => 'application/xaml+xml',
      ),
    ),
    'xap' =>
    array (
      't' =>
      array (
        0 => 'application/x-silverlight-app',
      ),
    ),
    'xar' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.xara',
        1 => 'application/x-xar',
      ),
    ),
    'xbap' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-xbap',
      ),
    ),
    'xbd' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujixerox.docuworks.binder',
      ),
    ),
    'xbel' =>
    array (
      't' =>
      array (
        0 => 'application/x-xbel',
      ),
    ),
    'xbl' =>
    array (
      't' =>
      array (
        0 => 'application/xml',
      ),
    ),
    'xbm' =>
    array (
      't' =>
      array (
        0 => 'image/x-xbitmap',
      ),
    ),
    'xcf' =>
    array (
      't' =>
      array (
        0 => 'image/x-xcf',
      ),
    ),
    'xcf.bz2' =>
    array (
      't' =>
      array (
        0 => 'image/x-compressed-xcf',
      ),
    ),
    'xcf.gz' =>
    array (
      't' =>
      array (
        0 => 'image/x-compressed-xcf',
      ),
    ),
    'xci' =>
    array (
      't' =>
      array (
        0 => 'application/x-nintendo-switch-xci',
      ),
    ),
    'xdf' =>
    array (
      't' =>
      array (
        0 => 'application/xcap-diff+xml',
      ),
    ),
    'xdgapp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.flatpak',
      ),
    ),
    'xdm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.syncml.dm+xml',
      ),
    ),
    'xdp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.xdp+xml',
      ),
    ),
    'xdssc' =>
    array (
      't' =>
      array (
        0 => 'application/dssc+xml',
      ),
    ),
    'xdw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fujixerox.docuworks',
      ),
    ),
    'xdxf' =>
    array (
      't' =>
      array (
        0 => 'application/x-xdxf+xml',
      ),
    ),
    'xenc' =>
    array (
      't' =>
      array (
        0 => 'application/xenc+xml',
      ),
    ),
    'xer' =>
    array (
      't' =>
      array (
        0 => 'application/patch-ops-error+xml',
      ),
    ),
    'xfdf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.xfdf',
      ),
    ),
    'xfdl' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.xfdl',
      ),
    ),
    'xhe' =>
    array (
      't' =>
      array (
        0 => 'audio/usac',
      ),
    ),
    'xht' =>
    array (
      't' =>
      array (
        0 => 'application/xhtml+xml',
      ),
    ),
    'xhtml' =>
    array (
      't' =>
      array (
        0 => 'application/xhtml+xml',
      ),
    ),
    'xhvml' =>
    array (
      't' =>
      array (
        0 => 'application/xv+xml',
      ),
    ),
    'xi' =>
    array (
      't' =>
      array (
        0 => 'audio/x-xi',
      ),
    ),
    'xif' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.xiff',
      ),
    ),
    'xla' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'xlam' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel.addin.macroenabled.12',
      ),
    ),
    'xlc' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'xld' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'xlf' =>
    array (
      't' =>
      array (
        0 => 'application/x-xliff+xml',
        1 => 'application/xliff+xml',
      ),
    ),
    'xliff' =>
    array (
      't' =>
      array (
        0 => 'application/xliff+xml',
      ),
    ),
    'xll' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.microsoft.portable-executable',
      ),
    ),
    'xlm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'xlr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-works',
      ),
    ),
    'xls' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'xlsb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel.sheet.binary.macroenabled.12',
      ),
    ),
    'xlsm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel.sheet.macroenabled.12',
      ),
    ),
    'xlsx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
      ),
    ),
    'xlt' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'xltm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel.template.macroenabled.12',
      ),
    ),
    'xltx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
      ),
    ),
    'xlw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'xm' =>
    array (
      't' =>
      array (
        0 => 'audio/xm',
        1 => 'audio/x-xm',
      ),
    ),
    'xmf' =>
    array (
      't' =>
      array (
        0 => 'audio/x-xmf',
      ),
    ),
    'xmi' =>
    array (
      't' =>
      array (
        0 => 'text/x-xmi',
      ),
    ),
    'xml' =>
    array (
      't' =>
      array (
        0 => 'application/xml',
      ),
    ),
    'xo' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.olpc-sugar',
      ),
    ),
    'xo8' =>
    array (
      't' =>
      array (
        0 => 'application/x-chip8-program',
      ),
    ),
    'xop' =>
    array (
      't' =>
      array (
        0 => 'application/xop+xml',
      ),
    ),
    'xpi' =>
    array (
      't' =>
      array (
        0 => 'application/x-xpinstall',
      ),
    ),
    'xpl' =>
    array (
      't' =>
      array (
        0 => 'application/xproc+xml',
      ),
    ),
    'xpm' =>
    array (
      't' =>
      array (
        0 => 'image/x-xpixmap',
      ),
    ),
    'xpr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.is-xpr',
      ),
    ),
    'xps' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-xpsdocument',
      ),
    ),
    'xpw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.intercon.formnet',
      ),
    ),
    'xpx' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.intercon.formnet',
      ),
    ),
    'xsd' =>
    array (
      't' =>
      array (
        0 => 'application/xml',
      ),
    ),
    'xsl' =>
    array (
      't' =>
      array (
        0 => 'application/xml',
        1 => 'application/xslt+xml',
      ),
    ),
    'xslfo' =>
    array (
      't' =>
      array (
        0 => 'text/x-xslfo',
      ),
    ),
    'xslt' =>
    array (
      't' =>
      array (
        0 => 'application/xslt+xml',
      ),
    ),
    'xsm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.syncml+xml',
      ),
    ),
    'xspf' =>
    array (
      't' =>
      array (
        0 => 'application/xspf+xml',
      ),
    ),
    'xul' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mozilla.xul+xml',
      ),
    ),
    'xvm' =>
    array (
      't' =>
      array (
        0 => 'application/xv+xml',
      ),
    ),
    'xvml' =>
    array (
      't' =>
      array (
        0 => 'application/xv+xml',
      ),
    ),
    'xwd' =>
    array (
      't' =>
      array (
        0 => 'image/x-xwindowdump',
      ),
    ),
    'xyz' =>
    array (
      't' =>
      array (
        0 => 'chemical/x-xyz',
      ),
    ),
    'xyze' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.radiance',
      ),
    ),
    'xz' =>
    array (
      't' =>
      array (
        0 => 'application/x-xz',
      ),
    ),
    'yaml' =>
    array (
      't' =>
      array (
        0 => 'application/yaml',
      ),
    ),
    'yang' =>
    array (
      't' =>
      array (
        0 => 'application/yang',
      ),
    ),
    'yin' =>
    array (
      't' =>
      array (
        0 => 'application/yin+xml',
      ),
    ),
    'yml' =>
    array (
      't' =>
      array (
        0 => 'application/yaml',
      ),
    ),
    'yt' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.youtube.yt',
      ),
    ),
    'z' =>
    array (
      't' =>
      array (
        0 => 'application/x-compress',
      ),
    ),
    'z1' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z2' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z3' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z4' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z5' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z6' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z64' =>
    array (
      't' =>
      array (
        0 => 'application/x-n64-rom',
      ),
    ),
    'z7' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z8' =>
    array (
      't' =>
      array (
        0 => 'application/x-zmachine',
      ),
    ),
    'z80' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-z80',
      ),
    ),
    'zabw' =>
    array (
      't' =>
      array (
        0 => 'application/x-abiword',
      ),
    ),
    'zaz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.zzazz.deck+xml',
      ),
    ),
    'zig' =>
    array (
      't' =>
      array (
        0 => 'text/x-zig',
      ),
    ),
    'zim' =>
    array (
      't' =>
      array (
        0 => 'application/x-openzim',
      ),
    ),
    'zip' =>
    array (
      't' =>
      array (
        0 => 'application/zip',
      ),
    ),
    'zipx' =>
    array (
      't' =>
      array (
        0 => 'application/zip',
      ),
    ),
    'zir' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.zul',
      ),
    ),
    'zirz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.zul',
      ),
    ),
    'zmm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.handheld-entertainment+xml',
      ),
    ),
    'zoo' =>
    array (
      't' =>
      array (
        0 => 'application/x-zoo',
      ),
    ),
    'zpaq' =>
    array (
      't' =>
      array (
        0 => 'application/x-zpaq',
      ),
    ),
    'zsav' =>
    array (
      't' =>
      array (
        0 => 'application/x-spss-sav',
      ),
    ),
    'zst' =>
    array (
      't' =>
      array (
        0 => 'application/zstd',
      ),
    ),
    'zx-state' =>
    array (
      't' =>
      array (
        0 => 'application/x-spectrum-szx',
      ),
    ),
    'zz' =>
    array (
      't' =>
      array (
        0 => 'application/zlib',
      ),
    ),
  ),
  'a' =>
  array (
    'application/acrobat' =>
    array (
      't' =>
      array (
        0 => 'application/pdf',
      ),
    ),
    'application/bat' =>
    array (
      't' =>
      array (
        0 => 'application/x-bat',
      ),
    ),
    'application/brotli' =>
    array (
      't' =>
      array (
        0 => 'application/x-brotli',
      ),
    ),
    'application/bzip2' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2',
      ),
    ),
    'application/cdr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
      ),
    ),
    'application/coreldraw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
      ),
    ),
    'application/dbase' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dbf',
      ),
    ),
    'application/dbf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dbf',
      ),
    ),
    'application/emf' =>
    array (
      't' =>
      array (
        0 => 'image/emf',
      ),
    ),
    'application/fidus+zip' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fiduswriter+zip',
      ),
    ),
    'application/fidusbook+zip' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fiduswriter.book+zip',
      ),
    ),
    'application/fidustemplate+zip' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fiduswriter.template+zip',
      ),
    ),
    'application/flatgeobuf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fgb',
      ),
    ),
    'application/font-woff' =>
    array (
      't' =>
      array (
        0 => 'font/woff',
      ),
    ),
    'application/futuresplash' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.flash.movie',
      ),
    ),
    'application/gpx' =>
    array (
      't' =>
      array (
        0 => 'application/gpx+xml',
      ),
    ),
    'application/hwp+zip' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwpx',
      ),
    ),
    'application/ico' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.microsoft.icon',
      ),
    ),
    'application/ics' =>
    array (
      't' =>
      array (
        0 => 'text/calendar',
      ),
    ),
    'application/java' =>
    array (
      't' =>
      array (
        0 => 'application/x-java',
      ),
    ),
    'application/java-byte-code' =>
    array (
      't' =>
      array (
        0 => 'application/x-java',
      ),
    ),
    'application/java-vm' =>
    array (
      't' =>
      array (
        0 => 'application/x-java',
      ),
    ),
    'application/javascript' =>
    array (
      't' =>
      array (
        0 => 'text/javascript',
      ),
    ),
    'application/lotus123' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'application/m3u' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mpegurl',
      ),
    ),
    'application/mdb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-access',
      ),
    ),
    'application/ms-tnef' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-tnef',
      ),
    ),
    'application/msaccess' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-access',
      ),
    ),
    'application/msexcel' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'application/mspowerpoint' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint',
      ),
    ),
    'application/nappdf' =>
    array (
      't' =>
      array (
        0 => 'application/pdf',
      ),
    ),
    'application/pcap' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.tcpdump.pcap',
      ),
    ),
    'application/pgp' =>
    array (
      't' =>
      array (
        0 => 'application/pgp-encrypted',
      ),
    ),
    'application/photoshop' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.adobe.photoshop',
      ),
    ),
    'application/pls' =>
    array (
      't' =>
      array (
        0 => 'audio/x-scpls',
      ),
    ),
    'application/powerpoint' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint',
      ),
    ),
    'application/prs.wavefront-obj' =>
    array (
      't' =>
      array (
        0 => 'model/obj',
      ),
    ),
    'application/smil' =>
    array (
      't' =>
      array (
        0 => 'application/smil+xml',
      ),
    ),
    'application/stuffit' =>
    array (
      't' =>
      array (
        0 => 'application/x-stuffit',
      ),
    ),
    'application/tga' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'application/vnd.adobe.illustrator' =>
    array (
      't' =>
      array (
        0 => 'application/illustrator',
      ),
    ),
    'application/vnd.flatgeobuf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.fgb',
      ),
    ),
    'application/vnd.geo+json' =>
    array (
      't' =>
      array (
        0 => 'application/geo+json',
      ),
    ),
    'application/vnd.haansoft-hwp' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwp',
      ),
    ),
    'application/vnd.haansoft-hwt' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwt',
      ),
    ),
    'application/vnd.hancom.hwpx' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwpx',
      ),
    ),
    'application/vnd.ms-3mfdocument' =>
    array (
      't' =>
      array (
        0 => 'model/3mf',
      ),
    ),
    'application/vnd.ms-word' =>
    array (
      't' =>
      array (
        0 => 'application/msword',
      ),
    ),
    'application/vnd.msaccess' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-access',
      ),
    ),
    'application/vnd.oasis.docbook+xml' =>
    array (
      't' =>
      array (
        0 => 'application/docbook+xml',
      ),
    ),
    'application/vnd.oasis.opendocument.database' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.base',
      ),
    ),
    'application/vnd.rn-realmedia-vbr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rn-realmedia',
      ),
    ),
    'application/vnd.rs-274x' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.gerber',
      ),
    ),
    'application/vnd.sdp' =>
    array (
      't' =>
      array (
        0 => 'application/sdp',
      ),
    ),
    'application/vnd.sun.xml.base' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.oasis.opendocument.base',
      ),
    ),
    'application/vnd.truedoc' =>
    array (
      't' =>
      array (
        0 => 'application/font-tdpfr',
      ),
    ),
    'application/vnd.wolfram.mathematica' =>
    array (
      't' =>
      array (
        0 => 'application/mathematica',
      ),
    ),
    'application/vnd.xdgapp' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.flatpak',
      ),
    ),
    'application/vnd.youtube.yt' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.youtube.yt',
      ),
    ),
    'application/wk1' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'application/wmf' =>
    array (
      't' =>
      array (
        0 => 'image/wmf',
      ),
    ),
    'application/wordperfect' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'application/wwf' =>
    array (
      't' =>
      array (
        0 => 'application/x-wwf',
      ),
    ),
    'application/x-123' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'application/x-annodex' =>
    array (
      't' =>
      array (
        0 => 'application/annodex',
      ),
    ),
    'application/x-bzip' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2',
      ),
    ),
    'application/x-bzip-compressed-tar' =>
    array (
      't' =>
      array (
        0 => 'application/x-bzip2-compressed-tar',
      ),
    ),
    'application/x-bzip3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.bzip3',
      ),
    ),
    'application/x-cbr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.comicbook-rar',
      ),
    ),
    'application/x-cbz' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.comicbook+zip',
      ),
    ),
    'application/x-cd-image' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.iso',
      ),
    ),
    'application/x-cda' =>
    array (
      't' =>
      array (
        0 => 'application/x-cdf',
      ),
    ),
    'application/x-cdr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
      ),
    ),
    'application/x-chess-pgn' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.chess-pgn',
      ),
    ),
    'application/x-chm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-htmlhelp',
      ),
    ),
    'application/x-class-file' =>
    array (
      't' =>
      array (
        0 => 'application/x-java',
      ),
    ),
    'application/x-coreldraw' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
      ),
    ),
    'application/x-dbase' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dbf',
      ),
    ),
    'application/x-dbf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dbf',
      ),
    ),
    'application/x-deb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.debian.binary-package',
      ),
    ),
    'application/x-debian-package' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.debian.binary-package',
      ),
    ),
    'application/x-docbook+xml' =>
    array (
      't' =>
      array (
        0 => 'application/docbook+xml',
      ),
    ),
    'application/x-drawio' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.jgraph.mxfile',
      ),
    ),
    'application/x-emf' =>
    array (
      't' =>
      array (
        0 => 'image/emf',
      ),
    ),
    'application/x-esri-shape' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shp',
      ),
    ),
    'application/x-esri-shape-index' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shx',
      ),
    ),
    'application/x-fd-file' =>
    array (
      't' =>
      array (
        0 => 'application/x-raw-floppy-disk-image',
      ),
    ),
    'application/x-fictionbook' =>
    array (
      't' =>
      array (
        0 => 'application/x-fictionbook+xml',
      ),
    ),
    'application/x-flash-video' =>
    array (
      't' =>
      array (
        0 => 'video/x-flv',
      ),
    ),
    'application/x-font-otf' =>
    array (
      't' =>
      array (
        0 => 'font/otf',
      ),
    ),
    'application/x-font-ttf' =>
    array (
      't' =>
      array (
        0 => 'font/ttf',
      ),
    ),
    'application/x-frame' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.framemaker',
      ),
    ),
    'application/x-gamecube-iso-image' =>
    array (
      't' =>
      array (
        0 => 'application/x-gamecube-rom',
      ),
    ),
    'application/x-gdscript' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.godot.gdscript',
      ),
    ),
    'application/x-gedcom' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.familysearch.gedcom',
      ),
    ),
    'application/x-geopackage' =>
    array (
      't' =>
      array (
        0 => 'application/geopackage+sqlite3',
      ),
    ),
    'application/x-gerber' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.gerber',
      ),
    ),
    'application/x-gettext' =>
    array (
      't' =>
      array (
        0 => 'text/x-gettext-translation',
      ),
    ),
    'application/x-gnome-app-info' =>
    array (
      't' =>
      array (
        0 => 'application/x-desktop',
      ),
    ),
    'application/x-godot-shader' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.godot.gdshader',
      ),
    ),
    'application/x-gpx' =>
    array (
      't' =>
      array (
        0 => 'application/gpx+xml',
      ),
    ),
    'application/x-gpx+xml' =>
    array (
      't' =>
      array (
        0 => 'application/gpx+xml',
      ),
    ),
    'application/x-gtar' =>
    array (
      't' =>
      array (
        0 => 'application/x-tar',
      ),
    ),
    'application/x-gzip' =>
    array (
      't' =>
      array (
        0 => 'application/gzip',
      ),
    ),
    'application/x-hfe-file' =>
    array (
      't' =>
      array (
        0 => 'application/x-hfe-floppy-image',
      ),
    ),
    'application/x-httpd-php' =>
    array (
      't' =>
      array (
        0 => 'application/x-php',
      ),
    ),
    'application/x-hwp+zip' =>
    array (
      't' =>
      array (
        0 => 'application/x-hwpx',
      ),
    ),
    'application/x-ipynb+json' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.jupyter',
      ),
    ),
    'application/x-iso9660-image' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.iso',
      ),
    ),
    'application/x-iwork-keynote-sffkey' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.keynote',
      ),
    ),
    'application/x-iwork-numbers-sffnumbers' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.numbers',
      ),
    ),
    'application/x-iwork-pages-sffpages' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apple.pages',
      ),
    ),
    'application/x-jar' =>
    array (
      't' =>
      array (
        0 => 'application/java-archive',
      ),
    ),
    'application/x-java-archive' =>
    array (
      't' =>
      array (
        0 => 'application/java-archive',
      ),
    ),
    'application/x-java-class' =>
    array (
      't' =>
      array (
        0 => 'application/x-java',
      ),
    ),
    'application/x-java-vm' =>
    array (
      't' =>
      array (
        0 => 'application/x-java',
      ),
    ),
    'application/x-javascript' =>
    array (
      't' =>
      array (
        0 => 'text/javascript',
      ),
    ),
    'application/x-kexiproject-sqlite' =>
    array (
      't' =>
      array (
        0 => 'application/x-kexiproject-sqlite3',
      ),
    ),
    'application/x-linguist' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.trolltech.linguist',
      ),
    ),
    'application/x-lotus123' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'application/x-lzh-compressed' =>
    array (
      't' =>
      array (
        0 => 'application/x-lha',
      ),
    ),
    'application/x-mathematica' =>
    array (
      't' =>
      array (
        0 => 'application/mathematica',
      ),
    ),
    'application/x-mbtiles+sql' =>
    array (
      't' =>
      array (
        0 => 'application/x-mbtiles',
      ),
    ),
    'application/x-mdb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-access',
      ),
    ),
    'application/x-mobi8-ebook' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.amazon.mobi8-ebook',
      ),
    ),
    'application/x-ms-dos-executable' =>
    array (
      't' =>
      array (
        0 => 'application/x-msdownload',
      ),
    ),
    'application/x-msaccess' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-access',
      ),
    ),
    'application/x-msdos-program' =>
    array (
      't' =>
      array (
        0 => 'application/x-bat',
      ),
    ),
    'application/x-msexcel' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
    'application/x-msmetafile' =>
    array (
      't' =>
      array (
        0 => 'image/wmf',
      ),
    ),
    'application/x-mspowerpoint' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-powerpoint',
      ),
    ),
    'application/x-msword' =>
    array (
      't' =>
      array (
        0 => 'application/msword',
      ),
    ),
    'application/x-nintendo-ds-rom' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nintendo.nitro.rom',
      ),
    ),
    'application/x-nx-xci' =>
    array (
      't' =>
      array (
        0 => 'application/x-nintendo-switch-xci',
      ),
    ),
    'application/x-ogg' =>
    array (
      't' =>
      array (
        0 => 'application/ogg',
      ),
    ),
    'application/x-osm+xml' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.openstreetmap.data+xml',
      ),
    ),
    'application/x-palm-database' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.palm',
      ),
    ),
    'application/x-parquet' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.apache.parquet',
      ),
    ),
    'application/x-pcap' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.tcpdump.pcap',
      ),
    ),
    'application/x-pdf' =>
    array (
      't' =>
      array (
        0 => 'application/pdf',
      ),
    ),
    'application/x-perl6' =>
    array (
      't' =>
      array (
        0 => 'text/x-perl6',
      ),
    ),
    'application/x-photoshop' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.adobe.photoshop',
      ),
    ),
    'application/x-pkcs12' =>
    array (
      't' =>
      array (
        0 => 'application/pkcs12',
      ),
    ),
    'application/x-protobuf-text' =>
    array (
      't' =>
      array (
        0 => 'text/x-protobuf-text',
      ),
    ),
    'application/x-quicktimeplayer' =>
    array (
      't' =>
      array (
        0 => 'application/x-quicktime-media-link',
      ),
    ),
    'application/x-rar' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rar',
      ),
    ),
    'application/x-rar-compressed' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.rar',
      ),
    ),
    'application/x-raw-disk-image' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.efi.img',
      ),
    ),
    'application/x-redhat-package-manager' =>
    array (
      't' =>
      array (
        0 => 'application/x-rpm',
      ),
    ),
    'application/x-reject' =>
    array (
      't' =>
      array (
        0 => 'text/x-reject',
      ),
    ),
    'application/x-rnc' =>
    array (
      't' =>
      array (
        0 => 'application/relax-ng-compact-syntax',
      ),
    ),
    'application/x-sap-file' =>
    array (
      't' =>
      array (
        0 => 'application/x-thomson-sap-image',
      ),
    ),
    'application/x-sdp' =>
    array (
      't' =>
      array (
        0 => 'application/sdp',
      ),
    ),
    'application/x-sf2' =>
    array (
      't' =>
      array (
        0 => 'audio/soundfont',
      ),
    ),
    'application/x-sf3' =>
    array (
      't' =>
      array (
        0 => 'audio/x-sf3',
      ),
    ),
    'application/x-shapefile' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.shp',
      ),
    ),
    'application/x-shellscript' =>
    array (
      't' =>
      array (
        0 => 'text/x-shellscript',
      ),
    ),
    'application/x-shockwave-flash' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.adobe.flash.movie',
      ),
    ),
    'application/x-sit' =>
    array (
      't' =>
      array (
        0 => 'application/x-stuffit',
      ),
    ),
    'application/x-sitx' =>
    array (
      't' =>
      array (
        0 => 'application/x-stuffitx',
      ),
    ),
    'application/x-smaf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.smaf',
      ),
    ),
    'application/x-snes-rom' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nintendo.snes.rom',
      ),
    ),
    'application/x-spss-savefile' =>
    array (
      't' =>
      array (
        0 => 'application/x-spss-sav',
      ),
    ),
    'application/x-sqlite3' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.sqlite3',
      ),
    ),
    'application/x-srt' =>
    array (
      't' =>
      array (
        0 => 'application/x-subrip',
      ),
    ),
    'application/x-targa' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'application/x-tex' =>
    array (
      't' =>
      array (
        0 => 'text/x-tex',
      ),
    ),
    'application/x-tga' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'application/x-trig' =>
    array (
      't' =>
      array (
        0 => 'application/trig',
      ),
    ),
    'application/x-troff' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
      ),
    ),
    'application/x-virtualbox-ova' =>
    array (
      't' =>
      array (
        0 => 'application/ovf',
      ),
    ),
    'application/x-virtualbox-vdi' =>
    array (
      't' =>
      array (
        0 => 'application/x-vdi-disk',
      ),
    ),
    'application/x-virtualbox-vhd' =>
    array (
      't' =>
      array (
        0 => 'application/x-vhd-disk',
      ),
    ),
    'application/x-virtualbox-vhdx' =>
    array (
      't' =>
      array (
        0 => 'application/x-vhdx-disk',
      ),
    ),
    'application/x-virtualbox-vmdk' =>
    array (
      't' =>
      array (
        0 => 'application/x-vmdk-disk',
      ),
    ),
    'application/x-vnd.kde.kexi' =>
    array (
      't' =>
      array (
        0 => 'application/x-kexiproject-sqlite3',
      ),
    ),
    'application/x-wbfs' =>
    array (
      't' =>
      array (
        0 => 'application/x-wii-rom',
      ),
    ),
    'application/x-wia' =>
    array (
      't' =>
      array (
        0 => 'application/x-wii-rom',
      ),
    ),
    'application/x-wii-iso-image' =>
    array (
      't' =>
      array (
        0 => 'application/x-wii-rom',
      ),
    ),
    'application/x-win-lnk' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-shortcut',
      ),
    ),
    'application/x-wmf' =>
    array (
      't' =>
      array (
        0 => 'image/wmf',
      ),
    ),
    'application/x-wordperfect' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.wordperfect',
      ),
    ),
    'application/x-xliff' =>
    array (
      't' =>
      array (
        0 => 'application/xliff+xml',
      ),
    ),
    'application/x-xspf+xml' =>
    array (
      't' =>
      array (
        0 => 'application/xspf+xml',
      ),
    ),
    'application/x-yaml' =>
    array (
      't' =>
      array (
        0 => 'application/yaml',
      ),
    ),
    'application/x-zip' =>
    array (
      't' =>
      array (
        0 => 'application/zip',
      ),
    ),
    'application/x-zip-compressed' =>
    array (
      't' =>
      array (
        0 => 'application/zip',
      ),
    ),
    'application/xps' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-xpsdocument',
      ),
    ),
    'audio/3gpp' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'audio/3gpp-encrypted' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'audio/3gpp2' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp2',
      ),
    ),
    'audio/amr-encrypted' =>
    array (
      't' =>
      array (
        0 => 'audio/amr',
      ),
    ),
    'audio/amr-wb-encrypted' =>
    array (
      't' =>
      array (
        0 => 'audio/amr-wb',
      ),
    ),
    'audio/dff' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dff',
      ),
    ),
    'audio/dsd' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dsf',
      ),
    ),
    'audio/dsf' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dsf',
      ),
    ),
    'audio/imelody' =>
    array (
      't' =>
      array (
        0 => 'text/x-imelody',
      ),
    ),
    'audio/m3u' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mpegurl',
      ),
    ),
    'audio/m4a' =>
    array (
      't' =>
      array (
        0 => 'audio/mp4',
      ),
    ),
    'audio/mp3' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'audio/mpegurl' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mpegurl',
      ),
    ),
    'audio/scpls' =>
    array (
      't' =>
      array (
        0 => 'audio/x-scpls',
      ),
    ),
    'audio/tta' =>
    array (
      't' =>
      array (
        0 => 'audio/x-tta',
      ),
    ),
    'audio/vnd.audible' =>
    array (
      't' =>
      array (
        0 => 'audio/x-pn-audibleaudio',
      ),
    ),
    'audio/vnd.m-realaudio' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.rn-realaudio',
      ),
    ),
    'audio/vnd.nokia.mobile-xmf' =>
    array (
      't' =>
      array (
        0 => 'audio/mobile-xmf',
      ),
    ),
    'audio/wav' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.wave',
      ),
    ),
    'audio/wma' =>
    array (
      't' =>
      array (
        0 => 'audio/x-ms-wma',
      ),
    ),
    'audio/x-669-mod' =>
    array (
      't' =>
      array (
        0 => 'audio/x-669',
      ),
    ),
    'audio/x-aac' =>
    array (
      't' =>
      array (
        0 => 'audio/aac',
      ),
    ),
    'audio/x-aiffc' =>
    array (
      't' =>
      array (
        0 => 'audio/x-aifc',
      ),
    ),
    'audio/x-annodex' =>
    array (
      't' =>
      array (
        0 => 'audio/annodex',
      ),
    ),
    'audio/x-cda' =>
    array (
      't' =>
      array (
        0 => 'application/x-cdf',
      ),
    ),
    'audio/x-dsd' =>
    array (
      't' =>
      array (
        0 => 'audio/x-dsf',
      ),
    ),
    'audio/x-dts' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.dts',
      ),
    ),
    'audio/x-dtshd' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.dts.hd',
      ),
    ),
    'audio/x-flac' =>
    array (
      't' =>
      array (
        0 => 'audio/flac',
      ),
    ),
    'audio/x-imelody' =>
    array (
      't' =>
      array (
        0 => 'text/x-imelody',
      ),
    ),
    'audio/x-m3u' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mpegurl',
      ),
    ),
    'audio/x-m4a' =>
    array (
      't' =>
      array (
        0 => 'audio/mp4',
      ),
    ),
    'audio/x-midi' =>
    array (
      't' =>
      array (
        0 => 'audio/midi',
      ),
    ),
    'audio/x-mp2' =>
    array (
      't' =>
      array (
        0 => 'audio/mp2',
      ),
    ),
    'audio/x-mp3' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'audio/x-mp3-playlist' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mpegurl',
      ),
    ),
    'audio/x-mpeg' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'audio/x-mpg' =>
    array (
      't' =>
      array (
        0 => 'audio/mpeg',
      ),
    ),
    'audio/x-ms-asx' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-asx',
      ),
    ),
    'audio/x-ms-wvx' =>
    array (
      't' =>
      array (
        0 => 'video/x-ms-wvx',
      ),
    ),
    'audio/x-multimate-mod' =>
    array (
      't' =>
      array (
        0 => 'audio/x-ult',
      ),
    ),
    'audio/x-multitrack' =>
    array (
      't' =>
      array (
        0 => 'audio/x-mtm',
      ),
    ),
    'audio/x-ogg' =>
    array (
      't' =>
      array (
        0 => 'audio/ogg',
      ),
    ),
    'audio/x-oggflac' =>
    array (
      't' =>
      array (
        0 => 'audio/x-flac+ogg',
      ),
    ),
    'audio/x-pn-realaudio' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.rn-realaudio',
      ),
    ),
    'audio/x-rn-3gpp-amr' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'audio/x-rn-3gpp-amr-encrypted' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'audio/x-rn-3gpp-amr-wb' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'audio/x-rn-3gpp-amr-wb-encrypted' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'audio/x-sf2' =>
    array (
      't' =>
      array (
        0 => 'audio/soundfont',
      ),
    ),
    'audio/x-shorten' =>
    array (
      't' =>
      array (
        0 => 'application/x-shorten',
      ),
    ),
    'audio/x-soundfont' =>
    array (
      't' =>
      array (
        0 => 'audio/soundfont',
      ),
    ),
    'audio/x-vorbis' =>
    array (
      't' =>
      array (
        0 => 'audio/vorbis',
      ),
    ),
    'audio/x-vorbis+ogg' =>
    array (
      't' =>
      array (
        0 => 'audio/vorbis',
      ),
    ),
    'audio/x-wav' =>
    array (
      't' =>
      array (
        0 => 'audio/vnd.wave',
      ),
    ),
    'audio/xmf' =>
    array (
      't' =>
      array (
        0 => 'audio/x-xmf',
      ),
    ),
    'flv-application/octet-stream' =>
    array (
      't' =>
      array (
        0 => 'video/x-flv',
      ),
    ),
    'image/avif-sequence' =>
    array (
      't' =>
      array (
        0 => 'image/avif',
      ),
    ),
    'image/cdr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
      ),
    ),
    'image/fax-g3' =>
    array (
      't' =>
      array (
        0 => 'image/g3fax',
      ),
    ),
    'image/fits' =>
    array (
      't' =>
      array (
        0 => 'application/fits',
      ),
    ),
    'image/ico' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.microsoft.icon',
      ),
    ),
    'image/icon' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.microsoft.icon',
      ),
    ),
    'image/jpeg2000' =>
    array (
      't' =>
      array (
        0 => 'image/jp2',
      ),
    ),
    'image/jpeg2000-image' =>
    array (
      't' =>
      array (
        0 => 'image/jp2',
      ),
    ),
    'image/nitf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nitf',
      ),
    ),
    'image/ntf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.nitf',
      ),
    ),
    'image/pdf' =>
    array (
      't' =>
      array (
        0 => 'application/pdf',
      ),
    ),
    'image/photoshop' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.adobe.photoshop',
      ),
    ),
    'image/pjpeg' =>
    array (
      't' =>
      array (
        0 => 'image/jpeg',
      ),
    ),
    'image/psd' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.adobe.photoshop',
      ),
    ),
    'image/targa' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'image/tga' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'image/vnd.mozilla.apng' =>
    array (
      't' =>
      array (
        0 => 'image/apng',
      ),
    ),
    'image/vnd.ms-photo' =>
    array (
      't' =>
      array (
        0 => 'image/jxr',
      ),
    ),
    'image/x-bmp' =>
    array (
      't' =>
      array (
        0 => 'image/bmp',
      ),
    ),
    'image/x-cdr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
      ),
    ),
    'image/x-dds' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.ms-dds',
      ),
    ),
    'image/x-djvu' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.djvu',
      ),
    ),
    'image/x-emf' =>
    array (
      't' =>
      array (
        0 => 'image/emf',
      ),
    ),
    'image/x-fits' =>
    array (
      't' =>
      array (
        0 => 'application/fits',
      ),
    ),
    'image/x-fpx' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.fpx',
      ),
    ),
    'image/x-hdr' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.radiance',
      ),
    ),
    'image/x-icb' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'image/x-ico' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.microsoft.icon',
      ),
    ),
    'image/x-icon' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.microsoft.icon',
      ),
    ),
    'image/x-iff' =>
    array (
      't' =>
      array (
        0 => 'image/x-ilbm',
      ),
    ),
    'image/x-jp2-codestream' =>
    array (
      't' =>
      array (
        0 => 'image/j2c',
      ),
    ),
    'image/x-jpeg2000-image' =>
    array (
      't' =>
      array (
        0 => 'image/jp2',
      ),
    ),
    'image/x-ms-bmp' =>
    array (
      't' =>
      array (
        0 => 'image/bmp',
      ),
    ),
    'image/x-panasonic-raw' =>
    array (
      't' =>
      array (
        0 => 'image/x-panasonic-rw',
      ),
    ),
    'image/x-panasonic-raw2' =>
    array (
      't' =>
      array (
        0 => 'image/x-panasonic-rw2',
      ),
    ),
    'image/x-pcx' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.zbrush.pcx',
      ),
    ),
    'image/x-photoshop' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.adobe.photoshop',
      ),
    ),
    'image/x-psd' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.adobe.photoshop',
      ),
    ),
    'image/x-targa' =>
    array (
      't' =>
      array (
        0 => 'image/x-tga',
      ),
    ),
    'image/x-win-metafile' =>
    array (
      't' =>
      array (
        0 => 'image/wmf',
      ),
    ),
    'image/x-wmf' =>
    array (
      't' =>
      array (
        0 => 'image/wmf',
      ),
    ),
    'image/x-xpm' =>
    array (
      't' =>
      array (
        0 => 'image/x-xpixmap',
      ),
    ),
    'image/x.djvu' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.djvu',
      ),
    ),
    'image/x.jls' =>
    array (
      't' =>
      array (
        0 => 'image/jls',
      ),
    ),
    'model/x.stl-ascii' =>
    array (
      't' =>
      array (
        0 => 'model/stl',
      ),
    ),
    'model/x.stl-binary' =>
    array (
      't' =>
      array (
        0 => 'model/stl',
      ),
    ),
    'text/crystal' =>
    array (
      't' =>
      array (
        0 => 'text/x-crystal',
      ),
    ),
    'text/directory' =>
    array (
      't' =>
      array (
        0 => 'text/vcard',
      ),
    ),
    'text/ecmascript' =>
    array (
      't' =>
      array (
        0 => 'application/ecmascript',
      ),
    ),
    'text/gedcom' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.familysearch.gedcom',
      ),
    ),
    'text/google-video-pointer' =>
    array (
      't' =>
      array (
        0 => 'text/x-google-video-pointer',
      ),
    ),
    'text/ico' =>
    array (
      't' =>
      array (
        0 => 'image/vnd.microsoft.icon',
      ),
    ),
    'text/jscript' =>
    array (
      't' =>
      array (
        0 => 'text/javascript',
      ),
    ),
    'text/mathml' =>
    array (
      't' =>
      array (
        0 => 'application/mathml+xml',
      ),
    ),
    'text/rdf' =>
    array (
      't' =>
      array (
        0 => 'application/rdf+xml',
      ),
    ),
    'text/rss' =>
    array (
      't' =>
      array (
        0 => 'application/rss+xml',
      ),
    ),
    'text/rtf' =>
    array (
      't' =>
      array (
        0 => 'application/rtf',
      ),
    ),
    'text/spreadsheet' =>
    array (
      't' =>
      array (
        0 => 'application/x-sylk',
      ),
    ),
    'text/vbs' =>
    array (
      't' =>
      array (
        0 => 'text/vbscript',
      ),
    ),
    'text/vnd.mermaid' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.mermaid',
      ),
    ),
    'text/vnd.qt.linguist' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.trolltech.linguist',
      ),
    ),
    'text/x-c' =>
    array (
      't' =>
      array (
        0 => 'text/x-csrc',
      ),
    ),
    'text/x-cmml' =>
    array (
      't' =>
      array (
        0 => 'text/cmml',
      ),
    ),
    'text/x-comma-separated-values' =>
    array (
      't' =>
      array (
        0 => 'text/csv',
      ),
    ),
    'text/x-csv' =>
    array (
      't' =>
      array (
        0 => 'text/csv',
      ),
    ),
    'text/x-dart' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.dart',
      ),
    ),
    'text/x-diff' =>
    array (
      't' =>
      array (
        0 => 'text/x-patch',
      ),
    ),
    'text/x-dtd' =>
    array (
      't' =>
      array (
        0 => 'application/xml-dtd',
      ),
    ),
    'text/x-fish' =>
    array (
      't' =>
      array (
        0 => 'application/x-fishscript',
      ),
    ),
    'text/x-lyx' =>
    array (
      't' =>
      array (
        0 => 'application/x-lyx',
      ),
    ),
    'text/x-markdown' =>
    array (
      't' =>
      array (
        0 => 'text/markdown',
      ),
    ),
    'text/x-msdos-batch' =>
    array (
      't' =>
      array (
        0 => 'application/x-bat',
      ),
    ),
    'text/x-nushell' =>
    array (
      't' =>
      array (
        0 => 'application/x-nuscript',
      ),
    ),
    'text/x-octave' =>
    array (
      't' =>
      array (
        0 => 'text/x-matlab',
      ),
    ),
    'text/x-opencl-src' =>
    array (
      't' =>
      array (
        0 => 'text/x-opencl-csrc',
      ),
    ),
    'text/x-opml' =>
    array (
      't' =>
      array (
        0 => 'text/x-opml+xml',
      ),
    ),
    'text/x-perl' =>
    array (
      't' =>
      array (
        0 => 'application/x-perl',
      ),
    ),
    'text/x-po' =>
    array (
      't' =>
      array (
        0 => 'text/x-gettext-translation',
      ),
    ),
    'text/x-pot' =>
    array (
      't' =>
      array (
        0 => 'text/x-gettext-translation-template',
      ),
    ),
    'text/x-r-source' =>
    array (
      't' =>
      array (
        0 => 'text/x-r',
      ),
    ),
    'text/x-rsrc' =>
    array (
      't' =>
      array (
        0 => 'text/x-r',
      ),
    ),
    'text/x-rst' =>
    array (
      't' =>
      array (
        0 => 'text/prs.fallenstein.rst',
      ),
    ),
    'text/x-ruby' =>
    array (
      't' =>
      array (
        0 => 'application/x-ruby',
      ),
    ),
    'text/x-server-parsed-html3' =>
    array (
      't' =>
      array (
        0 => 'text/x-server-parsed-html',
      ),
    ),
    'text/x-sh' =>
    array (
      't' =>
      array (
        0 => 'text/x-shellscript',
      ),
    ),
    'text/x-sql' =>
    array (
      't' =>
      array (
        0 => 'application/sql',
      ),
    ),
    'text/x-tcl' =>
    array (
      't' =>
      array (
        0 => 'text/tcl',
      ),
    ),
    'text/x-texinfo' =>
    array (
      't' =>
      array (
        0 => 'application/texinfo',
      ),
    ),
    'text/x-troff' =>
    array (
      't' =>
      array (
        0 => 'text/troff',
      ),
    ),
    'text/x-typst' =>
    array (
      't' =>
      array (
        0 => 'text/vnd.typst',
      ),
    ),
    'text/x-vcalendar' =>
    array (
      't' =>
      array (
        0 => 'text/calendar',
      ),
    ),
    'text/x-vcard' =>
    array (
      't' =>
      array (
        0 => 'text/vcard',
      ),
    ),
    'text/x-yaml' =>
    array (
      't' =>
      array (
        0 => 'application/yaml',
      ),
    ),
    'text/xml' =>
    array (
      't' =>
      array (
        0 => 'application/xml',
      ),
    ),
    'text/xml-external-parsed-entity' =>
    array (
      't' =>
      array (
        0 => 'application/xml-external-parsed-entity',
      ),
    ),
    'text/yaml' =>
    array (
      't' =>
      array (
        0 => 'application/yaml',
      ),
    ),
    'video/3gp' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'video/3gpp-encrypted' =>
    array (
      't' =>
      array (
        0 => 'video/3gpp',
      ),
    ),
    'video/avi' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'video/divx' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'video/fli' =>
    array (
      't' =>
      array (
        0 => 'video/x-flic',
      ),
    ),
    'video/flv' =>
    array (
      't' =>
      array (
        0 => 'video/x-flv',
      ),
    ),
    'video/mp4v-es' =>
    array (
      't' =>
      array (
        0 => 'video/mp4',
      ),
    ),
    'video/mpeg-system' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'video/msvideo' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'video/vivo' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.vivo',
      ),
    ),
    'video/vnd.divx' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'video/x-annodex' =>
    array (
      't' =>
      array (
        0 => 'video/annodex',
      ),
    ),
    'video/x-avi' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'video/x-flc' =>
    array (
      't' =>
      array (
        0 => 'video/x-flic',
      ),
    ),
    'video/x-fli' =>
    array (
      't' =>
      array (
        0 => 'video/x-flic',
      ),
    ),
    'video/x-m4v' =>
    array (
      't' =>
      array (
        0 => 'video/mp4',
      ),
    ),
    'video/x-matroska-3d' =>
    array (
      't' =>
      array (
        0 => 'video/matroska-3d',
      ),
    ),
    'video/x-mpeg' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'video/x-mpeg-system' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'video/x-mpeg2' =>
    array (
      't' =>
      array (
        0 => 'video/mpeg',
      ),
    ),
    'video/x-mpegurl' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.mpegurl',
      ),
    ),
    'video/x-ms-asf' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-asf',
      ),
    ),
    'video/x-ms-asf-plugin' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-asf',
      ),
    ),
    'video/x-ms-asx' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-asx',
      ),
    ),
    'video/x-ms-wax' =>
    array (
      't' =>
      array (
        0 => 'audio/x-ms-wax',
      ),
    ),
    'video/x-ms-wm' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-asf',
      ),
    ),
    'video/x-ms-wmx' =>
    array (
      't' =>
      array (
        0 => 'application/x-ms-asx',
      ),
    ),
    'video/x-msvideo' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.avi',
      ),
    ),
    'video/x-ogg' =>
    array (
      't' =>
      array (
        0 => 'video/ogg',
      ),
    ),
    'video/x-ogm' =>
    array (
      't' =>
      array (
        0 => 'video/x-ogm+ogg',
      ),
    ),
    'video/x-real-video' =>
    array (
      't' =>
      array (
        0 => 'video/vnd.rn-realvideo',
      ),
    ),
    'video/x-theora' =>
    array (
      't' =>
      array (
        0 => 'video/x-theora+ogg',
      ),
    ),
    'zz-application/zz-winassoc-123' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.lotus-1-2-3',
      ),
    ),
    'zz-application/zz-winassoc-cab' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-cab-compressed',
      ),
    ),
    'zz-application/zz-winassoc-cdr' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.corel-draw',
      ),
    ),
    'zz-application/zz-winassoc-doc' =>
    array (
      't' =>
      array (
        0 => 'application/msword',
      ),
    ),
    'zz-application/zz-winassoc-hlp' =>
    array (
      't' =>
      array (
        0 => 'application/winhlp',
      ),
    ),
    'zz-application/zz-winassoc-mdb' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-access',
      ),
    ),
    'zz-application/zz-winassoc-uu' =>
    array (
      't' =>
      array (
        0 => 'text/x-uuencode',
      ),
    ),
    'zz-application/zz-winassoc-xls' =>
    array (
      't' =>
      array (
        0 => 'application/vnd.ms-excel',
      ),
    ),
  ),
);
    // phpcs:enable
}

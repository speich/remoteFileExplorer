<?php
/**
 * Sets global variables, includes class files and intializes main objects.
 * This file needs to be included in every page
 */

// Autoload classes: use own autoloader when running standalone
// (../library/vendor/), else the host site's autoloader when integrated into
// a site's library folder (../../vendor/ = the site's library/vendor/).
if (file_exists(__DIR__.'/../library/vendor/autoload.php')) {
    require_once __DIR__.'/../library/vendor/autoload.php';
} elseif (file_exists(__DIR__.'/../../vendor/autoload.php')) {
    require_once __DIR__.'/../../vendor/autoload.php';
}

$timeout = 30;
set_time_limit($timeout);
date_default_timezone_set('Europe/Zurich');

// Base rfe paths on this file's location instead of the DOCUMENT_ROOT, so it
// works both standalone and integrated into a site's library folder
// (e.g. speich.net/library/remoteFileExplorer/php/).
// This file resides directly in the php/ folder.
$phpPath = rtrim(__DIR__, '/').'/';

// config paths
$rfeConfig = [
    'paths' => [
        'webroot' => $phpPath,
        'demo' => $phpPath.'fs/demo/',
        'fileSystemRoot' => $phpPath.'fs/',
        'thumbnailCache' => $phpPath.'fs/cache/'
    ]
];
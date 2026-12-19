<?php
declare(strict_types=1);

/**
 * CLI Helper to render a single PHP page in static export mode.
 * Usage: php scripts/render_page.php <page> <bn|en>
 */

$page = $argv[1] ?? 'index';
$lang = $argv[2] ?? 'bn';

putenv('HHC_STATIC_EXPORT=1');
putenv('HHC_EXPORT_LANG=' . $lang);
define('STATIC_EXPORT', true);
$_GET['lang'] = $lang;
$_SERVER['SCRIPT_NAME'] = $page . '.php';

$target = dirname(__DIR__) . DIRECTORY_SEPARATOR . $page . '.php';
if (!file_exists($target)) {
    fwrite(STDERR, "Page not found: {$target}\n");
    exit(1);
}

require $target;

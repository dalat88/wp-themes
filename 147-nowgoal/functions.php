<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (NWG_SITE['load'] as $nwg_file) {
    require_once __DIR__ . '/inc/' . $nwg_file . '.php';
}
unset($nwg_file);

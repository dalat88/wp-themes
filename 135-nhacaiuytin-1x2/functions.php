<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTMW_SITE['load'] as $utmw_file) {
    require_once __DIR__ . '/inc/' . $utmw_file . '.php';
}
unset($utmw_file);

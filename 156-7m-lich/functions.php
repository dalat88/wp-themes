<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVLI_SITE['load'] as $svli_file) {
    require_once __DIR__ . '/inc/' . $svli_file . '.php';
}
unset($svli_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (XLC_SITE['load'] as $xlc_file) {
    require_once __DIR__ . '/inc/' . $xlc_file . '.php';
}
unset($xlc_file);

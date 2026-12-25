<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNTS_SITE['load'] as $knts_file) {
    require_once __DIR__ . '/inc/' . $knts_file . '.php';
}
unset($knts_file);

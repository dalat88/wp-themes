<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNAH_SITE['load'] as $knah_file) {
    require_once __DIR__ . '/inc/' . $knah_file . '.php';
}
unset($knah_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTBI_SITE['load'] as $utbi_file) {
    require_once __DIR__ . '/inc/' . $utbi_file . '.php';
}
unset($utbi_file);

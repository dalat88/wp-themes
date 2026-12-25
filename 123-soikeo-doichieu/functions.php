<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKDC_SITE['load'] as $skdc_file) {
    require_once __DIR__ . '/inc/' . $skdc_file . '.php';
}
unset($skdc_file);

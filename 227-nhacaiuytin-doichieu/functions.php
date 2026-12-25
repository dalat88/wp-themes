<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTDC_SITE['load'] as $utdc_file) {
    require_once __DIR__ . '/inc/' . $utdc_file . '.php';
}
unset($utdc_file);

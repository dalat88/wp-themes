<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKRA_SITE['load'] as $skra_file) {
    require_once __DIR__ . '/inc/' . $skra_file . '.php';
}
unset($skra_file);

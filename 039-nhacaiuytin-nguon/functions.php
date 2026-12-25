<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTNG_SITE['load'] as $utng_file) {
    require_once __DIR__ . '/inc/' . $utng_file . '.php';
}
unset($utng_file);

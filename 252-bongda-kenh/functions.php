<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZKE_SITE['load'] as $bzke_file) {
    require_once __DIR__ . '/inc/' . $bzke_file . '.php';
}
unset($bzke_file);

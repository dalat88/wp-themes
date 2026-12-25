<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S122_SITE['load'] as $s122_file) {
    require_once __DIR__ . '/inc/' . $s122_file . '.php';
}
unset($s122_file);

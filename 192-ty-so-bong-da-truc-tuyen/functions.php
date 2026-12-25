<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S102_SITE['load'] as $s102_file) {
    require_once __DIR__ . '/inc/' . $s102_file . '.php';
}
unset($s102_file);

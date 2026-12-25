<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S126_SITE['load'] as $s126_file) {
    require_once __DIR__ . '/inc/' . $s126_file . '.php';
}
unset($s126_file);

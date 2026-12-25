<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S140_SITE['load'] as $s140_file) {
    require_once __DIR__ . '/inc/' . $s140_file . '.php';
}
unset($s140_file);

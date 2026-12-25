<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S131_SITE['load'] as $s131_file) {
    require_once __DIR__ . '/inc/' . $s131_file . '.php';
}
unset($s131_file);

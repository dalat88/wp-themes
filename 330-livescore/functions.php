<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S101_SITE['load'] as $s101_file) {
    require_once __DIR__ . '/inc/' . $s101_file . '.php';
}
unset($s101_file);

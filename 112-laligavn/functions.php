<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S264_SITE['load'] as $s264_file) {
    require_once __DIR__ . '/inc/' . $s264_file . '.php';
}
unset($s264_file);

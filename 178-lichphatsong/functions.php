<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S247_SITE['load'] as $s247_file) {
    require_once __DIR__ . '/inc/' . $s247_file . '.php';
}
unset($s247_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S191_SITE['load'] as $s191_file) {
    require_once __DIR__ . '/inc/' . $s191_file . '.php';
}
unset($s191_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S283_SITE['load'] as $s283_file) {
    require_once __DIR__ . '/inc/' . $s283_file . '.php';
}
unset($s283_file);

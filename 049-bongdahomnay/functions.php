<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S209_SITE['load'] as $s209_file) {
    require_once __DIR__ . '/inc/' . $s209_file . '.php';
}
unset($s209_file);

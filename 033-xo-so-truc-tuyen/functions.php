<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S156_SITE['load'] as $s156_file) {
    require_once __DIR__ . '/inc/' . $s156_file . '.php';
}
unset($s156_file);

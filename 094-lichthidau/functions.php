<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S212_SITE['load'] as $s212_file) {
    require_once __DIR__ . '/inc/' . $s212_file . '.php';
}
unset($s212_file);

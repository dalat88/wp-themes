<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S182_SITE['load'] as $s182_file) {
    require_once __DIR__ . '/inc/' . $s182_file . '.php';
}
unset($s182_file);

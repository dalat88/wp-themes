<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S129_SITE['load'] as $s129_file) {
    require_once __DIR__ . '/inc/' . $s129_file . '.php';
}
unset($s129_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S116_SITE['load'] as $s116_file) {
    require_once __DIR__ . '/inc/' . $s116_file . '.php';
}
unset($s116_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S157_SITE['load'] as $s157_file) {
    require_once __DIR__ . '/inc/' . $s157_file . '.php';
}
unset($s157_file);

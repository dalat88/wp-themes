<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S120_SITE['load'] as $s120_file) {
    require_once __DIR__ . '/inc/' . $s120_file . '.php';
}
unset($s120_file);

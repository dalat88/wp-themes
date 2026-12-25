<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S164_SITE['load'] as $s164_file) {
    require_once __DIR__ . '/inc/' . $s164_file . '.php';
}
unset($s164_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S190_SITE['load'] as $s190_file) {
    require_once __DIR__ . '/inc/' . $s190_file . '.php';
}
unset($s190_file);

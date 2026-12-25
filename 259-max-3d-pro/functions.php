<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S165_SITE['load'] as $s165_file) {
    require_once __DIR__ . '/inc/' . $s165_file . '.php';
}
unset($s165_file);

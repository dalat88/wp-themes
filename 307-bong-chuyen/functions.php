<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S177_SITE['load'] as $s177_file) {
    require_once __DIR__ . '/inc/' . $s177_file . '.php';
}
unset($s177_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S155_SITE['load'] as $s155_file) {
    require_once __DIR__ . '/inc/' . $s155_file . '.php';
}
unset($s155_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S266_SITE['load'] as $s266_file) {
    require_once __DIR__ . '/inc/' . $s266_file . '.php';
}
unset($s266_file);

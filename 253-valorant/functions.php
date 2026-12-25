<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S187_SITE['load'] as $s187_file) {
    require_once __DIR__ . '/inc/' . $s187_file . '.php';
}
unset($s187_file);

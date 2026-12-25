<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S257_SITE['load'] as $s257_file) {
    require_once __DIR__ . '/inc/' . $s257_file . '.php';
}
unset($s257_file);

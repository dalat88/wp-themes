<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S262_SITE['load'] as $s262_file) {
    require_once __DIR__ . '/inc/' . $s262_file . '.php';
}
unset($s262_file);

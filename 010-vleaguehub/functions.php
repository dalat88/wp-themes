<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S270_SITE['load'] as $s270_file) {
    require_once __DIR__ . '/inc/' . $s270_file . '.php';
}
unset($s270_file);

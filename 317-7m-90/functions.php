<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVNT_SITE['load'] as $svnt_file) {
    require_once __DIR__ . '/inc/' . $svnt_file . '.php';
}
unset($svnt_file);

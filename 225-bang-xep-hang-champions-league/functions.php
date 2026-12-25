<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S123_SITE['load'] as $s123_file) {
    require_once __DIR__ . '/inc/' . $s123_file . '.php';
}
unset($s123_file);

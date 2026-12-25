<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S273_SITE['load'] as $s273_file) {
    require_once __DIR__ . '/inc/' . $s273_file . '.php';
}
unset($s273_file);

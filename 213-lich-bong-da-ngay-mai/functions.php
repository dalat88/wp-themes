<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S113_SITE['load'] as $s113_file) {
    require_once __DIR__ . '/inc/' . $s113_file . '.php';
}
unset($s113_file);

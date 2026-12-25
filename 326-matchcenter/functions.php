<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S210_SITE['load'] as $s210_file) {
    require_once __DIR__ . '/inc/' . $s210_file . '.php';
}
unset($s210_file);

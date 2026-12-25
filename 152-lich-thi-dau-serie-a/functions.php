<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S118_SITE['load'] as $s118_file) {
    require_once __DIR__ . '/inc/' . $s118_file . '.php';
}
unset($s118_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S159_SITE['load'] as $s159_file) {
    require_once __DIR__ . '/inc/' . $s159_file . '.php';
}
unset($s159_file);

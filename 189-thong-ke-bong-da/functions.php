<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S125_SITE['load'] as $s125_file) {
    require_once __DIR__ . '/inc/' . $s125_file . '.php';
}
unset($s125_file);

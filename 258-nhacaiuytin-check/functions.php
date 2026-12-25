<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (NCC_SITE['load'] as $ncc_file) {
    require_once __DIR__ . '/inc/' . $ncc_file . '.php';
}
unset($ncc_file);

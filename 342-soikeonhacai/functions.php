<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKN_SITE['load'] as $skn_file) {
    require_once __DIR__ . '/inc/' . $skn_file . '.php';
}
unset($skn_file);

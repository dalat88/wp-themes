<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDHN_SITE['load'] as $bdhn_file) {
    require_once __DIR__ . '/inc/' . $bdhn_file . '.php';
}
unset($bdhn_file);

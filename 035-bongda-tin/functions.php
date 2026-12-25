<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDTN_SITE['load'] as $bdtn_file) {
    require_once __DIR__ . '/inc/' . $bdtn_file . '.php';
}
unset($bdtn_file);

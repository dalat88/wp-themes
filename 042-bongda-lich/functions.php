<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDLI_SITE['load'] as $bdli_file) {
    require_once __DIR__ . '/inc/' . $bdli_file . '.php';
}
unset($bdli_file);

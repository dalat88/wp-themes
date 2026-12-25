<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOMX_SITE['load'] as $gomx_file) {
    require_once __DIR__ . '/inc/' . $gomx_file . '.php';
}
unset($gomx_file);

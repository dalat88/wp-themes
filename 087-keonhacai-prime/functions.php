<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNPR_SITE['load'] as $knpr_file) {
    require_once __DIR__ . '/inc/' . $knpr_file . '.php';
}
unset($knpr_file);

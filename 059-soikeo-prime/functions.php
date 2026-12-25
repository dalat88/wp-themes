<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKPR_SITE['load'] as $skpr_file) {
    require_once __DIR__ . '/inc/' . $skpr_file . '.php';
}
unset($skpr_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOM_SITE['load'] as $gom_file) {
    require_once __DIR__ . '/inc/' . $gom_file . '.php';
}
unset($gom_file);

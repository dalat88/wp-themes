<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (LDE_SITE['load'] as $lde_file) {
    require_once __DIR__ . '/inc/' . $lde_file . '.php';
}
unset($lde_file);

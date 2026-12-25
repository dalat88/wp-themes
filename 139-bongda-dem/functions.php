<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZDE_SITE['load'] as $bzde_file) {
    require_once __DIR__ . '/inc/' . $bzde_file . '.php';
}
unset($bzde_file);

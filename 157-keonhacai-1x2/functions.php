<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNMW_SITE['load'] as $knmw_file) {
    require_once __DIR__ . '/inc/' . $knmw_file . '.php';
}
unset($knmw_file);

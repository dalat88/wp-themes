<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TLH_SITE['load'] as $tlh_file) {
    require_once __DIR__ . '/inc/' . $tlh_file . '.php';
}
unset($tlh_file);

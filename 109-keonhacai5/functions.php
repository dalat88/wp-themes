<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNM_SITE['load'] as $knm_file) {
    require_once __DIR__ . '/inc/' . $knm_file . '.php';
}
unset($knm_file);

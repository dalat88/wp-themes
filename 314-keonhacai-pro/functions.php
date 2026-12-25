<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNP_SITE['load'] as $knp_file) {
    require_once __DIR__ . '/inc/' . $knp_file . '.php';
}
unset($knp_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TNU_SITE['load'] as $tnu_file) {
    require_once __DIR__ . '/inc/' . $tnu_file . '.php';
}
unset($tnu_file);

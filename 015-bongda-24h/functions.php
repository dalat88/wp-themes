<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDHH_SITE['load'] as $bdhh_file) {
    require_once __DIR__ . '/inc/' . $bdhh_file . '.php';
}
unset($bdhh_file);

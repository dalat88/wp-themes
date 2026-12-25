<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKMW_SITE['load'] as $skmw_file) {
    require_once __DIR__ . '/inc/' . $skmw_file . '.php';
}
unset($skmw_file);

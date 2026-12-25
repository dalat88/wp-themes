<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDS_SITE['load'] as $bds_file) {
    require_once __DIR__ . '/inc/' . $bds_file . '.php';
}
unset($bds_file);

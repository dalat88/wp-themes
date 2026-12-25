<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KF_SITE['load'] as $kf_file) {
    require_once __DIR__ . '/inc/' . $kf_file . '.php';
}
unset($kf_file);

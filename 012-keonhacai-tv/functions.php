<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNT_SITE['load'] as $knt_file) {
    require_once __DIR__ . '/inc/' . $knt_file . '.php';
}
unset($knt_file);

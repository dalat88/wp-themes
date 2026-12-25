<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KBL_SITE['load'] as $kbl_file) {
    require_once __DIR__ . '/inc/' . $kbl_file . '.php';
}
unset($kbl_file);

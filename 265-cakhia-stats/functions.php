<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKST_SITE['load'] as $ckst_file) {
    require_once __DIR__ . '/inc/' . $ckst_file . '.php';
}
unset($ckst_file);

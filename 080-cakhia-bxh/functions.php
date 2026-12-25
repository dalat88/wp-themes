<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKBX_SITE['load'] as $ckbx_file) {
    require_once __DIR__ . '/inc/' . $ckbx_file . '.php';
}
unset($ckbx_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (NCB_SITE['load'] as $ncb_file) {
    require_once __DIR__ . '/inc/' . $ncb_file . '.php';
}
unset($ncb_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TKX_SITE['load'] as $tkx_file) {
    require_once __DIR__ . '/inc/' . $tkx_file . '.php';
}
unset($tkx_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KQX_SITE['load'] as $kqx_file) {
    require_once __DIR__ . '/inc/' . $kqx_file . '.php';
}
unset($kqx_file);

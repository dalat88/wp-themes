<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOTV_SITE['load'] as $gotv_file) {
    require_once __DIR__ . '/inc/' . $gotv_file . '.php';
}
unset($gotv_file);

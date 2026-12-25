<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (XTT_SITE['load'] as $xtt_file) {
    require_once __DIR__ . '/inc/' . $xtt_file . '.php';
}
unset($xtt_file);

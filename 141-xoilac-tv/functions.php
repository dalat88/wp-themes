<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (XLT_SITE['load'] as $xlt_file) {
    require_once __DIR__ . '/inc/' . $xlt_file . '.php';
}
unset($xlt_file);

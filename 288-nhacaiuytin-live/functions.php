<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTLV_SITE['load'] as $utlv_file) {
    require_once __DIR__ . '/inc/' . $utlv_file . '.php';
}
unset($utlv_file);

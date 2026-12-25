<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (PS_SITE['load'] as $ps_file) {
    require_once __DIR__ . '/inc/' . $ps_file . '.php';
}
unset($ps_file);

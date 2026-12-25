<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S139_SITE['load'] as $s139_file) {
    require_once __DIR__ . '/inc/' . $s139_file . '.php';
}
unset($s139_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S217_SITE['load'] as $s217_file) {
    require_once __DIR__ . '/inc/' . $s217_file . '.php';
}
unset($s217_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOHU_SITE['load'] as $gohu_file) {
    require_once __DIR__ . '/inc/' . $gohu_file . '.php';
}
unset($gohu_file);

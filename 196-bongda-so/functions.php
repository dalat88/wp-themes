<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDSO_SITE['load'] as $bdso_file) {
    require_once __DIR__ . '/inc/' . $bdso_file . '.php';
}
unset($bdso_file);

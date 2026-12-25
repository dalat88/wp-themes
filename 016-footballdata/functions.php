<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S290_SITE['load'] as $s290_file) {
    require_once __DIR__ . '/inc/' . $s290_file . '.php';
}
unset($s290_file);

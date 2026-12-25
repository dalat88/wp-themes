<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S110_SITE['load'] as $s110_file) {
    require_once __DIR__ . '/inc/' . $s110_file . '.php';
}
unset($s110_file);

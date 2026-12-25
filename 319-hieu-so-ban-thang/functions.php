<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S130_SITE['load'] as $s130_file) {
    require_once __DIR__ . '/inc/' . $s130_file . '.php';
}
unset($s130_file);

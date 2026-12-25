<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S204_SITE['load'] as $s204_file) {
    require_once __DIR__ . '/inc/' . $s204_file . '.php';
}
unset($s204_file);

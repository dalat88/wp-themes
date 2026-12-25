<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S200_SITE['load'] as $s200_file) {
    require_once __DIR__ . '/inc/' . $s200_file . '.php';
}
unset($s200_file);

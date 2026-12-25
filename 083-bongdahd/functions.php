<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S248_SITE['load'] as $s248_file) {
    require_once __DIR__ . '/inc/' . $s248_file . '.php';
}
unset($s248_file);

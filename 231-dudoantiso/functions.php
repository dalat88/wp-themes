<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S232_SITE['load'] as $s232_file) {
    require_once __DIR__ . '/inc/' . $s232_file . '.php';
}
unset($s232_file);

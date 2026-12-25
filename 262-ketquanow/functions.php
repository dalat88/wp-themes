<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S205_SITE['load'] as $s205_file) {
    require_once __DIR__ . '/inc/' . $s205_file . '.php';
}
unset($s205_file);

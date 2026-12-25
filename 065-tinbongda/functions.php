<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S251_SITE['load'] as $s251_file) {
    require_once __DIR__ . '/inc/' . $s251_file . '.php';
}
unset($s251_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S267_SITE['load'] as $s267_file) {
    require_once __DIR__ . '/inc/' . $s267_file . '.php';
}
unset($s267_file);

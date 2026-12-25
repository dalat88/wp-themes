<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S250_SITE['load'] as $s250_file) {
    require_once __DIR__ . '/inc/' . $s250_file . '.php';
}
unset($s250_file);

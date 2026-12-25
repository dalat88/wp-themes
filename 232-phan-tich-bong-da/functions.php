<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S133_SITE['load'] as $s133_file) {
    require_once __DIR__ . '/inc/' . $s133_file . '.php';
}
unset($s133_file);

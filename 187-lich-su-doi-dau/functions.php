<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S137_SITE['load'] as $s137_file) {
    require_once __DIR__ . '/inc/' . $s137_file . '.php';
}
unset($s137_file);

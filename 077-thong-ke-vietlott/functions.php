<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S170_SITE['load'] as $s170_file) {
    require_once __DIR__ . '/inc/' . $s170_file . '.php';
}
unset($s170_file);

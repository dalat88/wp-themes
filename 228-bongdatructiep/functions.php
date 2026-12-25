<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S241_SITE['load'] as $s241_file) {
    require_once __DIR__ . '/inc/' . $s241_file . '.php';
}
unset($s241_file);

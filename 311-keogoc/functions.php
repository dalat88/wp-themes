<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S228_SITE['load'] as $s228_file) {
    require_once __DIR__ . '/inc/' . $s228_file . '.php';
}
unset($s228_file);

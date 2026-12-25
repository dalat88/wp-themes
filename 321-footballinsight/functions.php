<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S240_SITE['load'] as $s240_file) {
    require_once __DIR__ . '/inc/' . $s240_file . '.php';
}
unset($s240_file);

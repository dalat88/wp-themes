<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S245_SITE['load'] as $s245_file) {
    require_once __DIR__ . '/inc/' . $s245_file . '.php';
}
unset($s245_file);

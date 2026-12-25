<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S161_SITE['load'] as $s161_file) {
    require_once __DIR__ . '/inc/' . $s161_file . '.php';
}
unset($s161_file);

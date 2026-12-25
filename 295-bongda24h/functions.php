<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S203_SITE['load'] as $s203_file) {
    require_once __DIR__ . '/inc/' . $s203_file . '.php';
}
unset($s203_file);

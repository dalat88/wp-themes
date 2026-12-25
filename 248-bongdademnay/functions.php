<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S214_SITE['load'] as $s214_file) {
    require_once __DIR__ . '/inc/' . $s214_file . '.php';
}
unset($s214_file);

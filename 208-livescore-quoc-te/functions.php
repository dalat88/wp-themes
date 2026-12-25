<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S108_SITE['load'] as $s108_file) {
    require_once __DIR__ . '/inc/' . $s108_file . '.php';
}
unset($s108_file);

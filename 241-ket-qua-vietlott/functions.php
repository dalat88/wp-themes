<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S167_SITE['load'] as $s167_file) {
    require_once __DIR__ . '/inc/' . $s167_file . '.php';
}
unset($s167_file);

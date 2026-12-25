<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S227_SITE['load'] as $s227_file) {
    require_once __DIR__ . '/inc/' . $s227_file . '.php';
}
unset($s227_file);

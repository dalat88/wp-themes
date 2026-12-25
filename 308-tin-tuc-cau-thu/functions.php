<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S149_SITE['load'] as $s149_file) {
    require_once __DIR__ . '/inc/' . $s149_file . '.php';
}
unset($s149_file);

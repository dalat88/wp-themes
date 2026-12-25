<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S193_SITE['load'] as $s193_file) {
    require_once __DIR__ . '/inc/' . $s193_file . '.php';
}
unset($s193_file);

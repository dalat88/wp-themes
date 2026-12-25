<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S105_SITE['load'] as $s105_file) {
    require_once __DIR__ . '/inc/' . $s105_file . '.php';
}
unset($s105_file);

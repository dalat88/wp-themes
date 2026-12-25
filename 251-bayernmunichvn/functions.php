<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S278_SITE['load'] as $s278_file) {
    require_once __DIR__ . '/inc/' . $s278_file . '.php';
}
unset($s278_file);

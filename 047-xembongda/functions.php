<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S242_SITE['load'] as $s242_file) {
    require_once __DIR__ . '/inc/' . $s242_file . '.php';
}
unset($s242_file);

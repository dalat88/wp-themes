<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S236_SITE['load'] as $s236_file) {
    require_once __DIR__ . '/inc/' . $s236_file . '.php';
}
unset($s236_file);

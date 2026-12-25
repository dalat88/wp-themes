<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S225_SITE['load'] as $s225_file) {
    require_once __DIR__ . '/inc/' . $s225_file . '.php';
}
unset($s225_file);

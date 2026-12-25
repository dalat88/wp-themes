<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S268_SITE['load'] as $s268_file) {
    require_once __DIR__ . '/inc/' . $s268_file . '.php';
}
unset($s268_file);

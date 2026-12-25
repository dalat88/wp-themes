<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S259_SITE['load'] as $s259_file) {
    require_once __DIR__ . '/inc/' . $s259_file . '.php';
}
unset($s259_file);

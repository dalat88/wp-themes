<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S221_SITE['load'] as $s221_file) {
    require_once __DIR__ . '/inc/' . $s221_file . '.php';
}
unset($s221_file);

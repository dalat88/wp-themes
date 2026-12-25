<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S207_SITE['load'] as $s207_file) {
    require_once __DIR__ . '/inc/' . $s207_file . '.php';
}
unset($s207_file);

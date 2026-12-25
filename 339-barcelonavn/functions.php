<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S277_SITE['load'] as $s277_file) {
    require_once __DIR__ . '/inc/' . $s277_file . '.php';
}
unset($s277_file);

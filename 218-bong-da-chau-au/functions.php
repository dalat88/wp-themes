<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S147_SITE['load'] as $s147_file) {
    require_once __DIR__ . '/inc/' . $s147_file . '.php';
}
unset($s147_file);

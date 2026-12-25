<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S286_SITE['load'] as $s286_file) {
    require_once __DIR__ . '/inc/' . $s286_file . '.php';
}
unset($s286_file);

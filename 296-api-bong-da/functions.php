<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S192_SITE['load'] as $s192_file) {
    require_once __DIR__ . '/inc/' . $s192_file . '.php';
}
unset($s192_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S171_SITE['load'] as $s171_file) {
    require_once __DIR__ . '/inc/' . $s171_file . '.php';
}
unset($s171_file);

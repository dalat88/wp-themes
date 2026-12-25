<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S151_SITE['load'] as $s151_file) {
    require_once __DIR__ . '/inc/' . $s151_file . '.php';
}
unset($s151_file);

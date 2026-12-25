<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S293_SITE['load'] as $s293_file) {
    require_once __DIR__ . '/inc/' . $s293_file . '.php';
}
unset($s293_file);

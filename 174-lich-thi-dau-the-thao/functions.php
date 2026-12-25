<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S197_SITE['load'] as $s197_file) {
    require_once __DIR__ . '/inc/' . $s197_file . '.php';
}
unset($s197_file);

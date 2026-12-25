<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S215_SITE['load'] as $s215_file) {
    require_once __DIR__ . '/inc/' . $s215_file . '.php';
}
unset($s215_file);

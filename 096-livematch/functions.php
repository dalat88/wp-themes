<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S206_SITE['load'] as $s206_file) {
    require_once __DIR__ . '/inc/' . $s206_file . '.php';
}
unset($s206_file);

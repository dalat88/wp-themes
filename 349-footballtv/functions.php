<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S243_SITE['load'] as $s243_file) {
    require_once __DIR__ . '/inc/' . $s243_file . '.php';
}
unset($s243_file);

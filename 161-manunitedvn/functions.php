<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S271_SITE['load'] as $s271_file) {
    require_once __DIR__ . '/inc/' . $s271_file . '.php';
}
unset($s271_file);

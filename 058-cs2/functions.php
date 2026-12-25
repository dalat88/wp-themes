<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S186_SITE['load'] as $s186_file) {
    require_once __DIR__ . '/inc/' . $s186_file . '.php';
}
unset($s186_file);

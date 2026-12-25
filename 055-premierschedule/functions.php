<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S216_SITE['load'] as $s216_file) {
    require_once __DIR__ . '/inc/' . $s216_file . '.php';
}
unset($s216_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S158_SITE['load'] as $s158_file) {
    require_once __DIR__ . '/inc/' . $s158_file . '.php';
}
unset($s158_file);

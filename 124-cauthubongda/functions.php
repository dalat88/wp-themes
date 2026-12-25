<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S284_SITE['load'] as $s284_file) {
    require_once __DIR__ . '/inc/' . $s284_file . '.php';
}
unset($s284_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S222_SITE['load'] as $s222_file) {
    require_once __DIR__ . '/inc/' . $s222_file . '.php';
}
unset($s222_file);

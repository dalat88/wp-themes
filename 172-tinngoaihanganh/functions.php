<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S255_SITE['load'] as $s255_file) {
    require_once __DIR__ . '/inc/' . $s255_file . '.php';
}
unset($s255_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S150_SITE['load'] as $s150_file) {
    require_once __DIR__ . '/inc/' . $s150_file . '.php';
}
unset($s150_file);

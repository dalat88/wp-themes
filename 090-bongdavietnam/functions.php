<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S291_SITE['load'] as $s291_file) {
    require_once __DIR__ . '/inc/' . $s291_file . '.php';
}
unset($s291_file);

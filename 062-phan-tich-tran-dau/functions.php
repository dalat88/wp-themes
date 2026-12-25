<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S134_SITE['load'] as $s134_file) {
    require_once __DIR__ . '/inc/' . $s134_file . '.php';
}
unset($s134_file);

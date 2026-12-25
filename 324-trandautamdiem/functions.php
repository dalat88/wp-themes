<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S239_SITE['load'] as $s239_file) {
    require_once __DIR__ . '/inc/' . $s239_file . '.php';
}
unset($s239_file);

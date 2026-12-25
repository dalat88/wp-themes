<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S199_SITE['load'] as $s199_file) {
    require_once __DIR__ . '/inc/' . $s199_file . '.php';
}
unset($s199_file);

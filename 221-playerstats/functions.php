<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S285_SITE['load'] as $s285_file) {
    require_once __DIR__ . '/inc/' . $s285_file . '.php';
}
unset($s285_file);

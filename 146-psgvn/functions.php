<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S279_SITE['load'] as $s279_file) {
    require_once __DIR__ . '/inc/' . $s279_file . '.php';
}
unset($s279_file);

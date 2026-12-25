<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S238_SITE['load'] as $s238_file) {
    require_once __DIR__ . '/inc/' . $s238_file . '.php';
}
unset($s238_file);

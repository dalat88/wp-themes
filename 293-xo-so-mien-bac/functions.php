<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S153_SITE['load'] as $s153_file) {
    require_once __DIR__ . '/inc/' . $s153_file . '.php';
}
unset($s153_file);

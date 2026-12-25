<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S263_SITE['load'] as $s263_file) {
    require_once __DIR__ . '/inc/' . $s263_file . '.php';
}
unset($s263_file);

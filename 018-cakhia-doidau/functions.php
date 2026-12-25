<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKDD_SITE['load'] as $ckdd_file) {
    require_once __DIR__ . '/inc/' . $ckdd_file . '.php';
}
unset($ckdd_file);

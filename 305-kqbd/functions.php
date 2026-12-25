<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KQB_SITE['load'] as $kqb_file) {
    require_once __DIR__ . '/inc/' . $kqb_file . '.php';
}
unset($kqb_file);

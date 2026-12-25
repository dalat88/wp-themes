<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KBH_SITE['load'] as $kbh_file) {
    require_once __DIR__ . '/inc/' . $kbh_file . '.php';
}
unset($kbh_file);

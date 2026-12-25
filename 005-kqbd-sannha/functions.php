<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZCN_SITE['load'] as $kzcn_file) {
    require_once __DIR__ . '/inc/' . $kzcn_file . '.php';
}
unset($kzcn_file);

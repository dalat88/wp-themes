<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZNA_SITE['load'] as $kzna_file) {
    require_once __DIR__ . '/inc/' . $kzna_file . '.php';
}
unset($kzna_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNA_SITE['load'] as $kna_file) {
    require_once __DIR__ . '/inc/' . $kna_file . '.php';
}
unset($kna_file);

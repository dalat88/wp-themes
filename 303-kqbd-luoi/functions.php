<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZLU_SITE['load'] as $kzlu_file) {
    require_once __DIR__ . '/inc/' . $kzlu_file . '.php';
}
unset($kzlu_file);

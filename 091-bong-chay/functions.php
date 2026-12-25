<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S178_SITE['load'] as $s178_file) {
    require_once __DIR__ . '/inc/' . $s178_file . '.php';
}
unset($s178_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TLS_SITE['load'] as $tls_file) {
    require_once __DIR__ . '/inc/' . $tls_file . '.php';
}
unset($tls_file);

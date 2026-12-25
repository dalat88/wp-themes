<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZSA_SITE['load'] as $bzsa_file) {
    require_once __DIR__ . '/inc/' . $bzsa_file . '.php';
}
unset($bzsa_file);

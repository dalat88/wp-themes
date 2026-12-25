<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTLI_SITE['load'] as $utli_file) {
    require_once __DIR__ . '/inc/' . $utli_file . '.php';
}
unset($utli_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S135_SITE['load'] as $s135_file) {
    require_once __DIR__ . '/inc/' . $s135_file . '.php';
}
unset($s135_file);

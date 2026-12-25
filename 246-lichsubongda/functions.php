<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S300_SITE['load'] as $s300_file) {
    require_once __DIR__ . '/inc/' . $s300_file . '.php';
}
unset($s300_file);

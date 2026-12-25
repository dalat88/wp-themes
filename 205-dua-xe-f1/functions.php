<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S180_SITE['load'] as $s180_file) {
    require_once __DIR__ . '/inc/' . $s180_file . '.php';
}
unset($s180_file);

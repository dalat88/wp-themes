<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S220_SITE['load'] as $s220_file) {
    require_once __DIR__ . '/inc/' . $s220_file . '.php';
}
unset($s220_file);

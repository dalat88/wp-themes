<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S136_SITE['load'] as $s136_file) {
    require_once __DIR__ . '/inc/' . $s136_file . '.php';
}
unset($s136_file);

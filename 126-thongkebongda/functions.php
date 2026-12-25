<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S281_SITE['load'] as $s281_file) {
    require_once __DIR__ . '/inc/' . $s281_file . '.php';
}
unset($s281_file);

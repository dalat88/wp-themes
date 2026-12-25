<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S162_SITE['load'] as $s162_file) {
    require_once __DIR__ . '/inc/' . $s162_file . '.php';
}
unset($s162_file);

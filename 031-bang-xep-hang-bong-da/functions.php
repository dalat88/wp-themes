<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S121_SITE['load'] as $s121_file) {
    require_once __DIR__ . '/inc/' . $s121_file . '.php';
}
unset($s121_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S166_SITE['load'] as $s166_file) {
    require_once __DIR__ . '/inc/' . $s166_file . '.php';
}
unset($s166_file);

<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S235_SITE['load'] as $s235_file) {
    require_once __DIR__ . '/inc/' . $s235_file . '.php';
}
unset($s235_file);

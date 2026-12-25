<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S208_SITE['load'] as $s208_file) {
    require_once __DIR__ . '/inc/' . $s208_file . '.php';
}
unset($s208_file);

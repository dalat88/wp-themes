<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S282_SITE['load'] as $s282_file) {
    require_once __DIR__ . '/inc/' . $s282_file . '.php';
}
unset($s282_file);

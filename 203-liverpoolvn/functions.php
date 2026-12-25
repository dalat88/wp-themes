<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S272_SITE['load'] as $s272_file) {
    require_once __DIR__ . '/inc/' . $s272_file . '.php';
}
unset($s272_file);

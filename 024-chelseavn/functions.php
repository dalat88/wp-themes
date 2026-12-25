<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S275_SITE['load'] as $s275_file) {
    require_once __DIR__ . '/inc/' . $s275_file . '.php';
}
unset($s275_file);

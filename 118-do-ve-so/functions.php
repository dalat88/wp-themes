<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S169_SITE['load'] as $s169_file) {
    require_once __DIR__ . '/inc/' . $s169_file . '.php';
}
unset($s169_file);

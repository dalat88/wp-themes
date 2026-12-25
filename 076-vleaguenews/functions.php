<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S294_SITE['load'] as $s294_file) {
    require_once __DIR__ . '/inc/' . $s294_file . '.php';
}
unset($s294_file);

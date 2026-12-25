<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S146_SITE['load'] as $s146_file) {
    require_once __DIR__ . '/inc/' . $s146_file . '.php';
}
unset($s146_file);

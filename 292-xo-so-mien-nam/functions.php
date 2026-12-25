<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S154_SITE['load'] as $s154_file) {
    require_once __DIR__ . '/inc/' . $s154_file . '.php';
}
unset($s154_file);

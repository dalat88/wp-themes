<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNKQ_SITE['load'] as $knkq_file) {
    require_once __DIR__ . '/inc/' . $knkq_file . '.php';
}
unset($knkq_file);

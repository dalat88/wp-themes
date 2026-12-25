<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNK_SITE['load'] as $knk_file) {
    require_once __DIR__ . '/inc/' . $knk_file . '.php';
}
unset($knk_file);

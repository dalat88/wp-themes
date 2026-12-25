<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTTS_SITE['load'] as $utts_file) {
    require_once __DIR__ . '/inc/' . $utts_file . '.php';
}
unset($utts_file);

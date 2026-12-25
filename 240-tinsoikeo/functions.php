<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TSK_SITE['load'] as $tsk_file) {
    require_once __DIR__ . '/inc/' . $tsk_file . '.php';
}
unset($tsk_file);

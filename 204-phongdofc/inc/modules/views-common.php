<?php
defined('ABSPATH') || exit;

function s238_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s238_contact_form(), 'ttl' => -1);
}

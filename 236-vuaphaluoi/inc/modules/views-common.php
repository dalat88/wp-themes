<?php
defined('ABSPATH') || exit;

function s283_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s283_contact_form(), 'ttl' => -1);
}

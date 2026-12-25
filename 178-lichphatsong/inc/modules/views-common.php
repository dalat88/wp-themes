<?php
defined('ABSPATH') || exit;

function s247_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s247_contact_form(), 'ttl' => -1);
}

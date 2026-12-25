<?php
defined('ABSPATH') || exit;

function s208_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s208_contact_form(), 'ttl' => -1);
}

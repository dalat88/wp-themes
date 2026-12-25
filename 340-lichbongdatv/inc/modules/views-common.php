<?php
defined('ABSPATH') || exit;

function s219_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s219_contact_form(), 'ttl' => -1);
}

<?php
defined('ABSPATH') || exit;

function s232_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s232_contact_form(), 'ttl' => -1);
}

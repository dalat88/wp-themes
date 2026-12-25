<?php
defined('ABSPATH') || exit;

function s206_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s206_contact_form(), 'ttl' => -1);
}

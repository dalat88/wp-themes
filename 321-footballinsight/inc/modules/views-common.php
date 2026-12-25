<?php
defined('ABSPATH') || exit;

function s240_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s240_contact_form(), 'ttl' => -1);
}

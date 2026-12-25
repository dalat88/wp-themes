<?php
defined('ABSPATH') || exit;

function s278_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s278_contact_form(), 'ttl' => -1);
}

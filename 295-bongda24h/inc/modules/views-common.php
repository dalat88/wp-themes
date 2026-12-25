<?php
defined('ABSPATH') || exit;

function s203_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s203_contact_form(), 'ttl' => -1);
}

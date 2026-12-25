<?php
defined('ABSPATH') || exit;

function s235_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s235_contact_form(), 'ttl' => -1);
}

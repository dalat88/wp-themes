<?php
defined('ABSPATH') || exit;

function s248_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s248_contact_form(), 'ttl' => -1);
}

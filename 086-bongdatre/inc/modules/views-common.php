<?php
defined('ABSPATH') || exit;

function s296_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s296_contact_form(), 'ttl' => -1);
}

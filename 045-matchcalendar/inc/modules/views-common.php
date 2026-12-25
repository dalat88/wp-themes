<?php
defined('ABSPATH') || exit;

function s213_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s213_contact_form(), 'ttl' => -1);
}

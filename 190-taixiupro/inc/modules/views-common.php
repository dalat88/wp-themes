<?php
defined('ABSPATH') || exit;

function s225_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s225_contact_form(), 'ttl' => -1);
}

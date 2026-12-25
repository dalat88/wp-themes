<?php
defined('ABSPATH') || exit;

function s221_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s221_contact_form(), 'ttl' => -1);
}

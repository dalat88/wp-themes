<?php
defined('ABSPATH') || exit;

function s223_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s223_contact_form(), 'ttl' => -1);
}

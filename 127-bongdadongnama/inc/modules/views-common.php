<?php
defined('ABSPATH') || exit;

function s295_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s295_contact_form(), 'ttl' => -1);
}

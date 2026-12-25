<?php
defined('ABSPATH') || exit;

function s257_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s257_contact_form(), 'ttl' => -1);
}

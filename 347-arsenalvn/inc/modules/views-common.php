<?php
defined('ABSPATH') || exit;

function s273_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s273_contact_form(), 'ttl' => -1);
}

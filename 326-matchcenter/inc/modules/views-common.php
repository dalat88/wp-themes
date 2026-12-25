<?php
defined('ABSPATH') || exit;

function s210_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s210_contact_form(), 'ttl' => -1);
}

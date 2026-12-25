<?php
defined('ABSPATH') || exit;

function s227_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s227_contact_form(), 'ttl' => -1);
}

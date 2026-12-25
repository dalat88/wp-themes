<?php
defined('ABSPATH') || exit;

function s262_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s262_contact_form(), 'ttl' => -1);
}

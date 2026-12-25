<?php
defined('ABSPATH') || exit;

function s251_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s251_contact_form(), 'ttl' => -1);
}

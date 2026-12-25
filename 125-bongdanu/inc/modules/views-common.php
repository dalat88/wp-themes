<?php
defined('ABSPATH') || exit;

function s297_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s297_contact_form(), 'ttl' => -1);
}

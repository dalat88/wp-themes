<?php
defined('ABSPATH') || exit;

function s266_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s266_contact_form(), 'ttl' => -1);
}

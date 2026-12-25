<?php
defined('ABSPATH') || exit;

function s290_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s290_contact_form(), 'ttl' => -1);
}

<?php
defined('ABSPATH') || exit;

function s300_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s300_contact_form(), 'ttl' => -1);
}

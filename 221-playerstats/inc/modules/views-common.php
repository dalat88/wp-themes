<?php
defined('ABSPATH') || exit;

function s285_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s285_contact_form(), 'ttl' => -1);
}
